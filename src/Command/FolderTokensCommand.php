<?php

namespace App\Command;

use App\Entity\Entry;
use App\Entity\StaticEntries;
use App\Entity\User;

use App\Repository\EntryRepository;
use App\Repository\StaticEntryRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

class FolderTokensCommand extends Command
{
    // the name of the command (the part after "bin/console")
    protected static $defaultName = 'app:folder-tokens';

    /**
     * @var EntityManagerInterface
     */
    private $entityManager;

    /**
     * @var EntryRepository
     */
    private $entryRepository;

    /**
     * @var StaticEntryRepository
     */
    private $staticEntryRepository;

    /**
     * @var UserRepository
     */
    private $userRepository;

    public function __construct(
        EntityManagerInterface $entityManager,
        EntryRepository $entryRepository,
        StaticEntryRepository $staticEntryRepository,
        UserRepository $userRepository)
    {
        parent::__construct();

        $this->entityManager = $entityManager;
        $this->entryRepository = $entryRepository;
        $this->staticEntryRepository = $staticEntryRepository;
        $this->userRepository = $userRepository;
    }

    protected function configure(): void
    {
        // should be able to run like 'php bin/console app:folder-tokens 1'
        $this->addArgument('user_id', InputArgument::REQUIRED, 'Enter user to test script on');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
		$io = new SymfonyStyle($input, $output);

		$usersRepo = $this->userRepository;
		$staticEntriesRepo = $this->staticEntryRepository;
		$entriesRepo = $this->entryRepository;

        // Sample use of finding latest. Result may be null (if deleted or non-existant) or the entry
        // $test = $entriesRepo->findLatestEntryForToken('FFF2CFA6-9A7B-45CE-ADF3-7C5AA13B0735');

        $userId = $input->getArgument('user_id');

    	/*
		steps:
		{
			Load all Users

			For Each User:
			{
				For Each int $folderSetId (1,2,3,4)
				{
					Array (assoc by int $folderId = 1), containing:
					{
						All Static Entries, where 'folderSetId' = $folderSetId, $folderId++, ordered by 'frequency' DESC

						All User's 'folder' Entries, where 'folderSetId' = $folderSetId, $folderId++, ordered by 'entryId' ASC
					}

					For Each Array Element:
					{
						Load all User's 'note' Entries, where 'folderEntryId' matches $folderId of array element

						For Each Note Entry:
						{
    						if 'folderToken' field is empty:
    						{
								Set 'folderToken' field to value of 'entryId' in above array element

								update entry in database
							}
						}
					}
				}
			 }
		 }
    	*/

		$patients = $this->$usersRepo->findAll();

		foreach ($patients as $patient)
		{
			$participantId = $patient->getParticipantId();


			for ($folderSetId = 0; $folderSetId > 5; $folderSetId++)
			{
				// assoc array of [token] = index
				$indices = array();

				$folderId = 1;

				$staticFolders =
					$staticEntriesRepo->createQueryBuilder('s')
						->andWhere('s.folderSetId = :fs_id')
						->setParameter('fs_id', $folderSetId)
						->orderBy('s.frequency', 'DESC')
						->getQuery()
						->getResult();

				foreach ($staticFolders as $staticFolder)
				{
					$indices[$staticFolder->getEntryToken()];

					// TODO: indices will contain only unique entry tokens, numbering to happen later, when itereating through indices.
				}


					$userFolders =
					$entriesRepo->createQueryBuilder('e')
						->andWhere('e.folderSetId = :fs_id')
						->setParameter('fs_id', $folderSetId)
						->orderBy('e.entryId', 'ASC')
						->getQuery()
						->getResult();



				// let assoc array hash out the repeats, last token sampled will 'win':

			}
		}

		/*
        $filepath = __DIR__ . '/../Data/static_entries.json';

        $data = json_decode(file_get_contents($filepath), true);

        $staticEntries = $data['items'];

        $tokens = [];
        foreach($staticEntries as $staticEntry) {
            $tokens[] = $staticEntry['entryToken'];
        }

        // Check if we have already imported any
        $existingEntries = $this->entryRepository->findByTokens($tokens);

        // Convert it to a map, so it's easy to check
        $existingMap = [];
        foreach($existingEntries as $existingEntry) {
            $existingMap[$existingEntry->getEntryToken()] = $existingEntry;
        }

        $entriesImported = 0;
        foreach($staticEntries as $staticEntry)
        {
            $entryToken = $staticEntry['entryToken'];
            $title = $staticEntry['title'];
            $frequency = $staticEntry['frequency'];
            $templateId = $staticEntry['templateId'];
            $folderSetId = $staticEntry['folderSetId'];

            if (array_key_exists($entryToken, $existingMap)) {
                $io->writeln("Skipping '$title' as the entryToken is already in the entries table - '$entryToken'");
            } else {
                $entriesImported++;

                $newEntry = new Entry();
                $newEntry->setTitle($title);
                $newEntry->setEntryToken($entryToken);
                $newEntry->setFrequency(intval($frequency));
                $newEntry->setTemplateId(intval($templateId));
                $newEntry->setFolderSetId(intval($folderSetId));
                $newEntry->setEntryType(Entry::TYPE_FOLDER);
                $newEntry->setIsStatic(true);

                $this->entityManager->persist($newEntry);
            }
        }
        */

        $this->entityManager->flush();

        $io->success("Success. Folder Tokens Added.");

        return Command::SUCCESS;
    }
}


