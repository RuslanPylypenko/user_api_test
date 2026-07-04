<?php

namespace App\Http\Controller;

use App\Http\Request\Auth\LoginRequest;
use App\Http\Response\User\AuthenticatedUserResponseDTO;
use App\UseCase\Auth\Login\LoginUser;
use App\UseCase\Auth\Login\LoginUserInput;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final class AuthController extends AbstractController
{
    #[Route('/v1/api/login', methods: ['POST'])]
    public function login(
        #[MapRequestPayload(validationFailedStatusCode: JsonResponse::HTTP_BAD_REQUEST)]
        LoginRequest $request,
        LoginUser $loginUser,
    ): JsonResponse {
        $result = $loginUser->execute(new LoginUserInput(
            login: $request->login(),
            password: $request->password(),
        ));

        return $this->json(AuthenticatedUserResponseDTO::fromUser($result->user, $result->apiToken)->toArray());
    }
}
