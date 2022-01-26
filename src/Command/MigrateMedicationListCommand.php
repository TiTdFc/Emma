<?php

declare(strict_types=1);

namespace App\Command;

use App\Entity\Entry;
use App\Repository\EntryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

/**
 * This command is re-entrant. It is safe to run multiple times.
 */
class MigrateMedicationListCommand extends Command
{
    // the name of the command (the part after "bin/console")
    protected static $defaultName = 'app:migrate:medication-list';

    /**
     * @var EntryRepository
     */
    private $entryRepository;

    /**
     * @var EntityManagerInterface
     */
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager, EntryRepository $entryRepository)
    {
        parent::__construct();
        $this->entryRepository = $entryRepository;
        $this->entityManager = $entityManager;
    }

    protected function configure(): void
    {
        $this
            ->setDescription('Update old medication list entries to have date_prescribed in the content, which copies the old "when" value.')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $modifiedEntries = 0;
        $offset = 0;
        $batchSize = 100;

        $queryBuilder = $this->entryRepository->createQueryBuilder('entry')
                                              ->andWhere('entry.folderToken = :folderToken')
                                              ->setParameter('folderToken', 'A94471A9-A6E2-4C62-98A5-46A16AADB812')
                                              ->setMaxResults($batchSize)
                                              ->orderBy('entry.timestampLocal')
        ;

        $entries = $queryBuilder->getQuery()->getResult();
        while(count($entries) !== 0) {
            /** @var Entry $entry */
            foreach($entries as $entry) {
                try {
                    $entryData = json_decode($entry->getContent(), true);
                    if (array_key_exists('when', $entryData) && !array_key_exists('date_prescribed', $entryData)) {
                        $entryData['date_prescribed'] = $entryData['when'];
                        $newContent = json_encode($entryData);
                        $entry->setContent($newContent);

                        $io->writeln("Entry {$entry->getId()} has been updated");
                        $modifiedEntries++;
                    }
                } catch (Exception $exception) {
                    $io->error($exception->getMessage());
                }
            }

            $this->entityManager->flush();

            $offset += $batchSize;
            $queryBuilder->setFirstResult($offset);
            $entries = $queryBuilder->getQuery()->getResult();
        }

        if ($modifiedEntries === 0) {
            $io->success('All entries up to date');
        } else {
            $io->success('Entries have been updated');
        }

        return Command::SUCCESS;
    }
}
