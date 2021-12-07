<?php

namespace App\Command;

use App\Entity\Entry;
use App\Entity\StaticEntries;
use App\Entity\User;

use App\Utility\EntityFilter;

use Doctrine\ORM\EntityManagerInterface;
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

    public function __construct(EntityManagerInterface $entityManager)
    {
        parent::__construct();

        $this->entityManager = $entityManager;
    }

    protected function configure(): void
    {
        // should be able to run like 'php bin/console app:folder-tokens 1'
        $this->addArgument('user_id', InputArgument::REQUIRED, 'Enter user to test script on');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
		$count = 0;
    	
    	$io = new SymfonyStyle($input, $output);
		
		$usersRepo = $this->entityManager->getRepository(User::class);
		$staticEntriesRepo = $this->entityManager->getRepository(StaticEntries::class);
		$entriesRepo = $this->entityManager->getRepository(Entry::class);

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
	
		$patient = $usersRepo->findOneBy(array('id' => $userId));
		$patients = $usersRepo->findAll();

		//foreach ($patients as $patient)
        foreach ($patients as $patient) {

            if ($patient != NULL) {
                //$participantId = $patient->getParticipantId();
                $participantId = $userId;
                /*
                // iterate through folder sets 0 to 4:
                for ($folderSetId = 0; $folderSetId < 5; $folderSetId++)
                {
                */
                // assoc array of [(virtual)index] = token
                $indices = array();

                $folderId = 1;

                // get all static folders for this folder set:
                $staticFolders =
                    $staticEntriesRepo->createQueryBuilder('s')
                        //->andWhere('s.folderSetId = :fs_id')
                        //->setParameter('fs_id', $folderSetId)
                        //->orderBy('s.frequency', 'DESC')
                        ->orderBy('s.entryId', 'ASC')
                        ->getQuery()
                        ->getResult();

                //adding in some testing counts @todo - remove
                var_dump("Static Folders Count: " . count($staticFolders));

                // assign virtual id and append each to $indices array:
                foreach ($staticFolders as $staticFolder) {
                    $indices[$folderId] = $staticFolder->getEntryToken();

                    $folderId++;
                }

                // get all user folders for this folder set:
                $userFolders =
                    $entriesRepo->createQueryBuilder('e')
                        ->andWhere("e.entryType = 'folder'")
                        //->andWhere('e.folderSetId = :fs_id')
                        //->setParameter('fs_id', $folderSetId)
                        ->andWhere('e.user = :participant')
                        ->setParameter('participant', $patient)
                        ->orderBy('e.entryId', 'ASC')
                        ->getQuery()
                        ->getResult();

                $filteredFolders = EntityFilter::leaveNewestByTokenUsingId($userFolders);

                var_dump("Filtered Folders Count: " . count($filteredFolders));

                // assign virtual id and append each to $indices array:
                foreach ($filteredFolders as $filteredFolder) {
                    $indices[$filteredFolder->getEntryId()] = $filteredFolder->getEntryToken();
                }
                /*
                // now all tokens of folders are present here: $indices[] Associate all notes with them:
                if ($folderSetId === 4) {
                    var_dump($indices);
                }
                */
                // find each note contained in 'folderEntryId' and set its 'folderToken' column:
                foreach ($indices as $index => $token) {
                    // get all notes with $index in 'folderEntryId' column:
                    $userNotes =
                        $entriesRepo->createQueryBuilder('e')
                            ->andWhere("e.entryType = 'note'")
                            //->andWhere("e.folderToken = ''") // NOTE: leaving this out will cause this script to update to latest folder containment
                            ->andWhere('e.user = :participant')
                            ->setParameter('participant', $patient)
                            ->andWhere('e.folderEntryId = :fe_id')
                            ->setParameter('fe_id', $index)
                            ->orderBy('e.entryId', 'ASC')
                            ->getQuery()
                            ->getResult();

                    foreach ($userNotes as $userNote) {
                        $userNote->setFolderToken($token);

                        $this->entityManager->persist($userNote);

                        $count++;
                    }
                    var_dump("User Notes Count: " . count($userNotes));

                }

            }
        }

        $this->entityManager->flush();

        $io->success("Success. $count folderToken fields updated.");

        return Command::SUCCESS;
    }
}


