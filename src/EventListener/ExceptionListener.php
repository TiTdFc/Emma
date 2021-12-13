<?php

declare(strict_types=1);

namespace App\EventListener;

use Exception;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\Notifier\Bridge\Slack\Block\SlackDividerBlock;
use Symfony\Component\Notifier\Bridge\Slack\Block\SlackHeaderBlock;
use Symfony\Component\Notifier\Bridge\Slack\Block\SlackSectionBlock;
use Symfony\Component\Notifier\Bridge\Slack\SlackOptions;
use Symfony\Component\Notifier\ChatterInterface;
use Symfony\Component\Notifier\Message\ChatMessage;
use Throwable;

class ExceptionListener
{
    /**
     * @var ChatterInterface
     */
    private $chatter;

    public function __construct(ChatterInterface $chatter)
    {
        $this->chatter = $chatter;
    }

    public function onKernelException(ExceptionEvent $event)
    {
        // You get the exception object from the received event
        $exception = $event->getThrowable();
        $url = $event->getRequest()->getUri();

        try {
            $this->sendSlackMessage($exception, $url);
        } catch (Exception $e) {
            $this->sendSlackMessage($e);
        }
    }

    public function sendSlackMessage(Throwable $exception, ?string $url = null)
    {
        $header = "Exception";
        // HttpExceptionInterface is a special type of exception that
        // holds status code and header details
        if ($exception instanceof HttpExceptionInterface) {
            $header .= " - " . $exception->getStatusCode();
        }

        $chatMessage = new ChatMessage('Exception');

        $trace = $exception->getTrace()[0];
        $formattedArgs = [];
        foreach($trace['args'] as $traceArg) {
            if (is_scalar($traceArg)) {
                $formattedArgs[] = $traceArg;
            } else {
                $formattedArgs[] = "";
            }
        }

        $args = join(',', $formattedArgs);
        $stackTraceFirst = sprintf("%s(%d): %s%s%s(%s)",
                                   $trace['file'],
                                   $trace['line'],
                                   $trace['class'],
                                   $trace['type'],
                                   $trace['function'],
                                   $args);

        $options = (new SlackOptions())
            ->block((new SlackHeaderBlock($header)));

        if (null !== $url) {
            $urlMessage = "URL: " . $url;
            $options = $options->block((new SlackSectionBlock())->text($urlMessage));
        }

        $options = $options->block((new SlackSectionBlock())->text(
                "Message: " . ($exception->getMessage() === '' ? 'None' : $exception->getMessage())
            ))
            ->block(new SlackDividerBlock())
            ->block((new SlackSectionBlock())->text($stackTraceFirst));

        $chatMessage->options($options);

        $this->chatter->send($chatMessage);
    }
}