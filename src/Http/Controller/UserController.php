<?php

namespace App\Http\Controller;

use App\Entity\User;
use App\Http\Request\User\ChangeUserPasswordRequest;
use App\Http\Request\User\CreateUserRequest;
use App\Http\Request\User\UpdateUserRequest;
use App\Http\Response\User\UserResponseDTO;
use App\Security\Voter\UserVoter;
use App\UseCase\User\ChangePassword\ChangeUserPassword;
use App\UseCase\User\ChangePassword\ChangeUserPasswordInput;
use App\UseCase\User\Create\CreateUser;
use App\UseCase\User\Create\CreateUserInput;
use App\UseCase\User\Delete\DeleteUser;
use App\UseCase\User\Delete\DeleteUserInput;
use App\UseCase\User\Update\UpdateUser;
use App\UseCase\User\Update\UpdateUserInput;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/v1/api/users')]
final class UserController extends AbstractController
{
    #[Route('', methods: ['POST'])]
    public function create(
        #[MapRequestPayload(validationFailedStatusCode: JsonResponse::HTTP_BAD_REQUEST)]
        CreateUserRequest $request,
        CreateUser $createUser
    ): JsonResponse {
        $this->denyAccessUnlessGranted(UserVoter::CREATE);

        $user = $createUser->execute(new CreateUserInput(
            login: $request->login(),
            phone: $request->phone(),
            password: $request->password(),
            confirmation: $request->confirmation(),
            role: $request->role(),
        ));

        return $this->json(
            data: UserResponseDTO::fromUser($user)->toArray(),
            status: JsonResponse::HTTP_CREATED,
        );
    }

    #[Route('/{id<\d+>}', methods: ['GET'])]
    public function show(User $user): JsonResponse
    {
        $this->denyAccessUnlessGranted(UserVoter::VIEW, $user);

        return $this->json(UserResponseDTO::fromUser($user)->toArray());
    }

    #[Route('/{id<\d+>}', methods: ['PATCH'])]
    public function update(
        User $user,
        #[MapRequestPayload(validationFailedStatusCode: JsonResponse::HTTP_BAD_REQUEST)]
        UpdateUserRequest $request,
        UpdateUser $updateUser
    ): JsonResponse {
        $this->denyAccessUnlessGranted(UserVoter::UPDATE, $user);

        $updatedUser = $updateUser->execute(new UpdateUserInput(
            userId: $user->getId(),
            login: $request->login(),
            phone: $request->phone(),
            role: $request->role(),
        ));

        return $this->json(UserResponseDTO::fromUser($updatedUser)->toArray());
    }

    #[Route('/{id<\d+>}/password', methods: ['PATCH'])]
    public function changePassword(
        User $user,
        #[MapRequestPayload(validationFailedStatusCode: JsonResponse::HTTP_BAD_REQUEST)]
        ChangeUserPasswordRequest $request,
        ChangeUserPassword $changeUserPassword
    ): JsonResponse {
        $this->denyAccessUnlessGranted(UserVoter::UPDATE, $user);

        $updatedUser = $changeUserPassword->execute(new ChangeUserPasswordInput(
            userId: $user->getId(),
            currentPassword: $request->currentPassword(),
            newPassword: $request->newPassword(),
            confirmation: $request->confirmation(),
        ));

        return $this->json(UserResponseDTO::fromUser($updatedUser)->toArray());
    }

    #[Route('/{id<\d+>}', methods: ['DELETE'])]
    public function delete(
        User $user,
        DeleteUser $deleteUser
    ): JsonResponse {
        $this->denyAccessUnlessGranted(UserVoter::DELETE, $user);

        $deleteUser->execute(new DeleteUserInput($user->getId()));

        return $this->json(null, JsonResponse::HTTP_NO_CONTENT);
    }
}
