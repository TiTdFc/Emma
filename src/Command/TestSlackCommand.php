<?php

namespace App\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Notifier\Bridge\Slack\Block\SlackHeaderBlock;
use Symfony\Component\Notifier\Bridge\Slack\Block\SlackSectionBlock;
use Symfony\Component\Notifier\Bridge\Slack\SlackOptions;
use Symfony\Component\Notifier\ChatterInterface;
use Symfony\Component\Notifier\Message\ChatMessage;

class TestSlackCommand extends Command
{
    // the name of the command (the part after "bin/console")
    protected static $defaultName = 'app:test:slack';

    /**
     * @var ChatterInterface
     */
    private $chatter;

    public function __construct(ChatterInterface $chatter)
    {
        parent::__construct();
        $this->chatter = $chatter;
    }

    protected function configure(): void
    {
//        $this
//            ->addArgument('arg1', InputArgument::OPTIONAL, 'Argument description')
//            ->addOption('option1', null, InputOption::VALUE_NONE, 'Option description')
//        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $chatMessage = new ChatMessage('Exception');

        $options = (new SlackOptions())
            ->block((new SlackHeaderBlock('Header')))
            ->block((new SlackSectionBlock())->text('Message'));

        $chatMessage->options($options);

        $this->chatter->send($chatMessage);

        $io->success('Slack Message Sent');

        return Command::SUCCESS;
    }
}
