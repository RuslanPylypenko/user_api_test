<?php

namespace App\EventSubscriber;

use App\Exception\DomainException;
use App\Exception\User\InvalidCredentialsException;
use App\Exception\User\UserNotFoundException;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Validator\Exception\ValidationFailedException;
use Throwable;

final class ExceptionSubscriber implements EventSubscriberInterface
{
    /** @return array<string, string> */
    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::EXCEPTION => 'onKernelException',
        ];
    }

    public function onKernelException(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();

        $event->setResponse(new JsonResponse(
            $this->payload($exception),
            $this->statusCode($exception),
        ));
    }

    /** @return array<string, mixed> */
    private function payload(Throwable $exception): array
    {
        $validationFailedException = $this->validationFailedException($exception);

        if ($validationFailedException instanceof ValidationFailedException) {
            return [
                'error' => 'Invalid request.',
                'errors' => $this->validationErrors($validationFailedException),
            ];
        }

        return [
            'error' => $this->message($exception),
        ];
    }

    private function message(Throwable $exception): string
    {
        if ($exception instanceof DomainException || $exception instanceof BadRequestHttpException) {
            return $exception->getMessage();
        }

        if ($exception instanceof AccessDeniedException) {
            return 'Forbidden.';
        }

        if ($exception instanceof MethodNotAllowedHttpException) {
            return Response::$statusTexts[JsonResponse::HTTP_NOT_FOUND];
        }

        if ($exception instanceof HttpExceptionInterface) {
            return Response::$statusTexts[$exception->getStatusCode()] ?? 'HTTP error.';
        }

        return 'Internal server error.';
    }

    private function statusCode(Throwable $exception): int
    {
        return match (true) {
            $exception instanceof InvalidCredentialsException => JsonResponse::HTTP_UNAUTHORIZED,
            $exception instanceof UserNotFoundException => JsonResponse::HTTP_NOT_FOUND,
            $exception instanceof MethodNotAllowedHttpException => JsonResponse::HTTP_NOT_FOUND,
            $exception instanceof HttpExceptionInterface => $exception->getStatusCode(),
            $exception instanceof BadRequestHttpException,
            $exception instanceof DomainException => JsonResponse::HTTP_BAD_REQUEST,
            $exception instanceof AccessDeniedException => JsonResponse::HTTP_FORBIDDEN,
            default => JsonResponse::HTTP_INTERNAL_SERVER_ERROR,
        };
    }

    private function validationFailedException(Throwable $exception): ?ValidationFailedException
    {
        do {
            if ($exception instanceof ValidationFailedException) {
                return $exception;
            }

            $exception = $exception->getPrevious();
        } while ($exception instanceof Throwable);

        return null;
    }

    /** @return list<array{field: string, message: string}> */
    private function validationErrors(ValidationFailedException $exception): array
    {
        $errors = [];

        foreach ($exception->getViolations() as $violation) {
            $errors[] = [
                'field' => $violation->getPropertyPath(),
                'message' => $violation->getMessage(),
            ];
        }

        return $errors;
    }
}
