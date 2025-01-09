<?php

declare(strict_types=1);

namespace App\EventListener;

use App\Api\ApiAuthenticationException;
use App\Repository\UserRepository;
use Exception;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\Notifier\Bridge\Slack\Block\SlackDividerBlock;
use Symfony\Component\Notifier\Bridge\Slack\Block\SlackHeaderBlock;
use Symfony\Component\Notifier\Bridge\Slack\Block\SlackSectionBlock;
use Symfony\Component\Notifier\Bridge\Slack\SlackOptions;
use Symfony\Component\Notifier\ChatterInterface;
use Symfony\Component\Notifier\Message\ChatMessage;
use Symfony\Component\Security\Core\Security;
use Throwable;

class ExceptionListener
{
    /**
     * @var ChatterInterface
     */
    private $chatter;

    /**
     * @var Security
     */
    private $security;

    /**
     * @var LoggerInterface
     */
    private $logger;

    /**
     * @var RequestStack
     */
    private $requestStack;

    /**
     * @var UserRepository
     */
    private $userRepository;

    /**
     * @var boolean
     */
    private $sendSlackMessages;

    /** @var array key => bool where key is a path to skip */
    private static $skipList = [
        '.env' => true,
        'favicon.ico' => true,
        'apple-touch-icon.png' => true,
        'apple-touch-icon-precomposed.png' => true,
    ];

    private static $prefixSkips = [
        'console' => true,
        'config' => true,
        'myadmin' => true,
        'solr' => true,
        'vtech' => true,
        'vendor' => true,
    ];

    public function __construct(
        Security $security,
        ChatterInterface $chatter,
        LoggerInterface $logger,
        RequestStack $requestStack,
        UserRepository $userRepository)
    {
        $this->chatter = $chatter;
        $this->security = $security;
        $this->logger = $logger;
        $this->requestStack = $requestStack;
        $this->userRepository = $userRepository;
        $this->sendSlackMessages = true;
    }

    private function getUser() {
        $user = $this->security->getUser();
        if (null !== $user) {
            return $user;
        }

        $data = json_decode($this->requestStack->getCurrentRequest()->getContent(), true);
        if (null === $data) {
            return null;
        }

        if (array_key_exists('user', $data)) {
            $userId = $data['user']['participantId'];
            $userToken = $data['user']['token'];

            return $this->userRepository->findOneBy(['id' => $userId, 'token' => $userToken]);
        }

        if (array_key_exists('participantId', $data)) {
            $userId = $data['participantId'];
            $userToken = $data['token'];

            return $this->userRepository->findOneBy(['id' => $userId, 'token' => $userToken]);
        }

        if (array_key_exists('username', $data)) {
            return $this->userRepository->findOneBy(['username' => $data['username']]);
        }

        return null;
    }

    private function shouldSkip(ExceptionEvent $event): bool
    {
        $userAgent = $event->getRequest()->headers->get('user-agent', '');
        if (str_contains($userAgent, 'Slackbot-LinkExpanding')) {
            return true;
        }

        $exception = $event->getThrowable();
        if (!($exception instanceof HttpExceptionInterface)) {
            return false;
        }

        $statusCode = $exception->getStatusCode();

        // Skip NOT FOUND, and Access Denied
//        if ($statusCode === Response::HTTP_FORBIDDEN ||
          if ($statusCode === Response::HTTP_NOT_FOUND) {
            return true;
        }

        $path = $event->getRequest()->getPathInfo();
        $fullPath = $event->getRequest()->getUri();

        $message = "Path: " . $fullPath . "\nSource IP: " . $event->getRequest()->getClientIp();
        $message .= "\n" . $exception->getMessage();
        $this->logger->warning($message);

        // If it's not a known symfony route, skip it.
        $route = $event->getRequest()->attributes->get('_route');
        if (null === $route) {
            return true;
        }

        // Exact Matches
        $pathWithoutLeadingSlash = strtolower(substr($path, 1));
        if (array_key_exists($pathWithoutLeadingSlash, self::$skipList)) {
            return true;
        }

        // Prefix Matches
        $parts = explode('/', $pathWithoutLeadingSlash);
        if (count($parts) !== 0) {
            if (array_key_exists($parts[0], self::$prefixSkips)) {
                return true;
            }
        }

        // Don't send exceptions related to failure to logging in via app
        // Such as incorrect credentials
        if ($exception instanceof ApiAuthenticationException) {
            return true;
        }

        return false;
    }

    public function onKernelException(ExceptionEvent $event)
    {
        if ($this->shouldSkip($event)) {
            return;
        }

        // You get the exception object from the received event
        $exception = $event->getThrowable();
        $url = $event->getRequest()->getUri();
        $userAgent = $event->getRequest()->headers->get('user-agent');

        $appVersion = $event->getRequest()->headers->get('dmn-app-version');
        $ip = $event->getRequest()->getClientIp();

        try {
            $this->sendSlackMessage($exception, $url, $userAgent, $appVersion, $ip);
        } catch (Exception $e) {
            $this->sendSlackMessage($e, null, "PHP", null);
        }
    }

    public function sendSlackMessage(Throwable $exception, ?string $url = null, ?string $userAgent = null, ?string $appVersion = null, ?string $ip = null)
    {
        if (!$this->sendSlackMessages) {
            return;
        }

        $request = $this->requestStack->getCurrentRequest();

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

        $userId = "none";
        $user = $this->getUser();
        if (null !== $user) {
            $userId = $user->getId();
        }

        $userMessage = "User ID: " . $userId;
        $options = $options->block((new SlackSectionBlock())->text($userMessage));

        if (null !== $ip) {
            $ipAddressMessage = "IP: " . $ip;
            $options = $options->block((new SlackSectionBlock())->text($ipAddressMessage));
        }

        if (null !== $userAgent) {
            $deviceMessage = "User Agent: " . $userAgent;
            $options = $options->block((new SlackSectionBlock())->text($deviceMessage));
        }

        if (null !== $appVersion) {
            $appVersionMessage = "App Version: " . $appVersion;
            $options = $options->block((new SlackSectionBlock())->text($appVersionMessage));
        }

        if ($exception instanceof HttpExceptionInterface) {
            $headers = $exception->getHeaders();
            if (array_key_exists('referer', $headers)) {
                $referer = $headers['referer'];
                if (count($referer) > 0) {
                    $referer = $referer[0];
                }

                $referer = "Referer: "  . $referer;
                
                $options->block(new SlackDividerBlock())
                    ->block((new SlackSectionBlock())->text($referer));
            }
        } else if ($request !== null) {
            if ($request->headers->has('referer')) {
                $referer = $request->headers->get('referer');

                $options->block(new SlackDividerBlock())
                    ->block((new SlackSectionBlock())->text("Referer: "  . $referer));
            }
        }

        $options = $options->block((new SlackSectionBlock())->text(
                "Message: " . ($exception->getMessage() === '' ? 'None' : $exception->getMessage())
            ))
            ->block(new SlackDividerBlock())
            ->block((new SlackSectionBlock())->text($stackTraceFirst));


        $chatMessage->options($options);

        $this->chatter->send($chatMessage);

    }

    /**
     * If true, will send applicable slack messages.
     * If false, will not send any messages. False is more for local work/debugging,
     * where you don't want your errors during development to go through.
     * @param bool $sendSlackMessages
     * @return ExceptionListener
     */
    public function setSendSlackMessages(bool $sendSlackMessages)
    {
        $this->sendSlackMessages = $sendSlackMessages;

        return $this;
    }
}