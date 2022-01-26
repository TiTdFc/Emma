<?php

namespace App\Command;

use App\Entity\Entry;
use App\Repository\EntryRepository;
use App\Utility\DateUtil;
use App\Utility\Uuid;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

/**
 * This command is re-entrant. It is safe to run multiple times.
 *
 * The old process for moving notes was to create an "EDIT" action with the new folder token set.
 * This is problematic because you have to load the entire history of an entry to find out which folder it goes to.
 * You can not just say - give me all the notes for this folder.
 *
 * The new process creates a "DELETE" action for the old note, and a new "CREATE" action for the new note.
 * The new note has a new token and folder token. Otherwise, it is the same.
 */
class MigrateMovedNotesCommand extends Command
{
    // the name of the command (the part after "bin/console")
    protected static $defaultName = 'app:migrate:moved-notes';

    /**
     * @var EntryRepository
     */
    private $entryRepository;

    /**
     * @var EntityManagerInterface
     */
    private $entityManager;

    public function __construct(EntryRepository $entryRepository, EntityManagerInterface $entityManager)
    {
        parent::__construct();
        $this->entryRepository = $entryRepository;
        $this->entityManager = $entityManager;
    }

    protected function configure(): void
    {
        $this
            ->setDescription('Updates old moved notes to delete the old note, and create it for the new folder.')
            ->addArgument('participantId', InputArgument::OPTIONAL, 'Limit the command to a participant')
        ;
    }

    /**
     * Goes through a list of entries (assumed to be of the same token)
     * And returns [
     *   'source' => Entry // This is the last entry data before it was moved
     *   'destination' => Entry // This is the last entry data, after it was moved
     * ]
     *
     * Note:
     * * if there is a delete action as the latest entry, an empty array is returned.
     * * if there is only a single record, or no "move" action, an empty array is returned
     * * the destination entry is not new, it is one of the records passed in
     * * the entries are sorted by timestampLocal with timezone, and entryId is used as a tie-breaker,
     *   with a larger entryId being later in the array
     *
     * @param Entry[] $entries
     * @return array
     */
    private function entryListToMoveData(array $entries): array
    {
        if (count($entries) < 2) {
            return [];
        }

        usort($entries, function (Entry $a, Entry $b) {
            // If first entry doesn't have a timestamp, it should be first
            if (null === $a->getTimestampLocal()) {
                return -1;
            }

            // Second one doesn't have a timestamp, so it should be first
            if (null === $b->getTimestampLocal()) {
                return 1;
            }

            $comparison = DateUtil::compareDateTimeTimeZone($a->getTimestampWithTimezone(), $b->getTimestampWithTimezone());
            if ($comparison !== 0) {
                return $comparison;
            }

            return $a->getId() - $b->getId();
        });

        $lastEntry = $entries[count($entries) - 1];
        if ($lastEntry->getAction() === Entry::ACTION_DELETE) {
            return [];
        }

        $source = $entries[0];

        /** @var Entry|null $destination */
        $destination = null;

        foreach($entries as $entry) {
            if ($entry->getFolderToken() === $source->getFolderToken()) {
                $source = $entry;
                continue;
            }

            if (null === $destination) {
                $destination = $entry;
                continue;
            }

            if ($entry->getFolderToken() === $destination->getFolderToken()) {
                $destination = $entry;
                continue;
            }

            $source = $destination;
            $destination = $entry;
        }

        // No move occurred
        if (null === $destination) {
            return [];
        }

        return [
            'source' => $source,
            'destination' => $destination
        ];
    }

    private function manyEntriesToMoveData(array $entryMapping): array
    {
        $moveData = [];

        foreach($entryMapping as $token => $entries) {
            $newData = $this->entryListToMoveData($entries);
            if (count($newData) !== 0) {
                $moveData[] = $newData;
            }
        }

        return $moveData;
    }

    private function processMoveEntryData(array $moveData)
    {
        // Because we create a DELETE entry when we move an entry and we remove entries to move
        // if there's a DELETE entry, there's no need to check if there is an entry with the same
        // data created with the new folder token
        foreach($moveData as $moveDatum) {
            /** @var Entry $source */
            $source = $moveDatum['source'];

            /** @var Entry $destination */
            $destination = $moveDatum['destination'];

            $deleteEntry = $source->delete();

            $movedEntry = $destination->copy();
            $movedEntry->setAction(Entry::ACTION_CREATE);
            $movedEntry->setEntryToken(Uuid::guidv4());


            // TODO print this instead of persisting for now.
            echo "participant: {$source->getUser()->getId()} - moving entry with id {$source->getId()}\n";
//            $this->entityManager->persist($deleteEntry);
//            $this->entityManager->persist($movedEntry);
        }
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $participantId = $input->getArgument('participantId');

        // This algorithm proceeds as follows
        // 1. Organize the entries so we know which entry was moved and what the final data should be
        //    if a note was moved several times, we are only concerned with the final move
        // 2. For each moved note, create a new note with the exact same data except auto generated fields.
        //    At the same time, create a DELETE entry for the original note - we want to "delete" it.
        //    It is possible this was already done by an earlier run of this command, so check if there is already
        //    an entry with the exact same data as this new note.


        // 1. Organize the entries
        // Note: we paginate these, as there could be thousands of records
        // With pagination it gets tricky because we don't know if the last entry we look at is the latest
        // One way to determine this is ordering them by timestamp, and if there is a change in token,
        // then we have the latest. If an entry has been deleted, we skip it.

        // This keeps track of all entries for a given token.
        // these may not have all of the records for a token
        $entryMapping = [];

        // This keeps track of all entries for a given token that we know
        // holds all of the data
        $finishedEntryMapping = [];

        $offset = 0;
        $batchSize = 100;

        $queryBuilder = $this->entryRepository->createQueryBuilder('entry')
            ->andWhere('entry.entryType = :entryType')
            ->setParameter('entryType', 'note')
            ->setMaxResults($batchSize)
            ->orderBy('entry.entryToken, entry.entryId') // set a default ordering to ensure consistency of records
        ;

        if (null !== $participantId) {
            $queryBuilder = $queryBuilder->andWhere('entry.user = :participantId')
                                         ->setParameter('participantId', $participantId)
            ;
        }

        $lastToken = null;

        $entries = $queryBuilder->getQuery()->getResult();
        while(count($entries) !== 0) {
            /** @var Entry $entry */
            foreach($entries as $entry) {
               if (!array_key_exists($entry->getToken(), $entryMapping)) {
                   $entryMapping[$entry->getToken()] = [];
               }

               $entryMapping[$entry->getToken()][] = $entry;

               if ($lastToken !== $entry->getToken() && $lastToken !== null) {
                   $finishedEntryMapping[$lastToken] = $entryMapping[$lastToken];
                   unset($entryMapping[$lastToken]);
               }

               $lastToken = $entry->getToken();
            }

            $moveData = $this->manyEntriesToMoveData($finishedEntryMapping);
            $this->processMoveEntryData($moveData);
            $finishedEntryMapping = [];

            $offset += $batchSize;
            $queryBuilder->setFirstResult($offset);
            $entries = $queryBuilder->getQuery()->getResult();
        }

        $moveData = $this->manyEntriesToMoveData($entryMapping);
        $this->processMoveEntryData($moveData);
        $entryMapping = [];
        $finishedEntryMapping = [];

        // TODO
//        $this->entityManager->flush();

        // TODO repeat logic for finished entry mapping

        // Get all entries that are notes (entry type) that have the create and edit action
        // organize them so you get all of them keyed by token.
        // For each token, go through the events ordered by timestampLocal, then eventId.
        // If there is an edit with a different folderToken, we know it was moved
        //


        $io->success('Entries moved successfully');

        return Command::SUCCESS;
    }
}
