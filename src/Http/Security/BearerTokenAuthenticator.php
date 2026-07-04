<?php

namespace App\Http\Security;

use App\Repository\UserRepository;
use App\ValueObject\ApiToken;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAuthenticationException;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\Authenticator\Passport\SelfValidatingPassport;
use Symfony\Component\Security\Http\EntryPoint\AuthenticationEntryPointInterface;

final class BearerTokenAuthenticator extends AbstractAuthenticator implements AuthenticationEntryPointInterface
{
    public function __construct(private UserRepository $users)
    {
    }

    public function supports(Request $request): ?bool
    {
        $authorization = $request->headers->get('Authorization');

        return is_string($authorization) && str_starts_with($authorization, 'Bearer ');
    }

    public function authenticate(Request $request): Passport
    {
        $authorization = $request->headers->get('Authorization');

        if (!is_string($authorization) || !str_starts_with($authorization, 'Bearer ')) {
            throw new CustomUserMessageAuthenticationException('Bearer token is required.');
        }

        $token = substr($authorization, 7);

        if ('' === trim($token)) {
            throw new CustomUserMessageAuthenticationException('Bearer token is required.');
        }

        $apiTokenHash = ApiToken::create($token)->hash();

        return new SelfValidatingPassport(new UserBadge(
            $apiTokenHash,
            function (string $apiTokenHash) {
                $user = $this->users->findOneByApiTokenHash($apiTokenHash);

                if (null === $user) {
                    throw new CustomUserMessageAuthenticationException('Invalid bearer token.');
                }

                return $user;
            },
        ));
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        return null;
    }

    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): ?Response
    {
        return $this->unauthorizedResponse();
    }

    public function start(Request $request, ?AuthenticationException $authException = null): Response
    {
        return $this->unauthorizedResponse();
    }

    private function unauthorizedResponse(): JsonResponse
    {
        return new JsonResponse(['error' => 'Unauthorized.'], JsonResponse::HTTP_UNAUTHORIZED);
    }
}
