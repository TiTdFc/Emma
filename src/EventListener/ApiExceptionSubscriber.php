<?php

declare(strict_types=1);

namespace App\EventListener;

use App\Api\ApiException;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\KernelEvents;

class ApiExceptionSubscriber implements EventSubscriberInterface
{
    private $debug;

    public function __construct(string $env)
    {
        $this->debug = $env === 'dev';
    }

    public function onKernelException(ExceptionEvent $event)
    {
        // only reply to /api URLs
        if (!str_starts_with($event->getRequest()->getPathInfo(), '/api') &&
            !str_starts_with($event->getRequest()->getPathInfo(), '/json')) {
            return;
        }

        $e = $event->getThrowable();

        $statusCode = 500;
        if ($e instanceof HttpExceptionInterface) {
            $statusCode = $e->getStatusCode();
        }

        // allow 500 errors to be thrown
        if ($this->debug && $statusCode >= 500) {
            return;
        }

        if ($e instanceof ApiException) {
            $data = $e->getData();
        } else {
            $data = [];
            /*
             * If it's an HttpException message (e.g. for 404, 403),
             * we'll say as a rule that the exception message is safe
             * for the client. Otherwise, it could be some sensitive
             * low-level exception, which should *not* be exposed
             */
            if ($e instanceof HttpExceptionInterface) {
                $data['detail'] = $e->getMessage();
            }
        }

        $response = new JsonResponse($data, $statusCode);
        $response->headers->set('Content-Type', 'application/json');

        $event->setResponse($response);
    }

    public static function getSubscribedEvents()
    {
        return [
            KernelEvents::EXCEPTION => 'onKernelException',
        ];
    }
}
