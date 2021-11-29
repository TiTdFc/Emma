<?php

namespace App\Command;

use App\Entity\Entry;
use App\Entity\User;
use App\Repository\EntryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

class ImportStaticEntriesCommand extends Command
{
    // the name of the command (the part after "bin/console")
    protected static $defaultName = 'app:import-static-entries';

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
        // Do nothing
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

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

        $this->entityManager->flush();

        $io->success("Success. $entriesImported Static entries imported");

        return Command::SUCCESS;
    }
}
