<?php

namespace App\Http\Controller;

use App\Http\Request\User\ChangeUserPasswordRequest;
use App\Http\Request\User\CreateUserRequest;
use App\Http\Request\User\UpdateUserRequest;
use App\Http\Response\User\UserResponseDTO;
use App\Repository\UserRepository;
use App\Security\Voter\UserVoter;
use App\UseCase\User\ChangePassword\ChangeUserPassword;
use App\UseCase\User\ChangePassword\ChangeUserPasswordInput;
use App\UseCase\User\Create\CreateUser;
use App\UseCase\User\Create\CreateUserInput;
use App\UseCase\User\Delete\DeleteUser;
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

        $result = $createUser->execute(new CreateUserInput(
            login: $request->login(),
            phone: $request->phone(),
            password: $request->password(),
            confirmation: $request->confirmation(),
            role: $request->role(),
        ));

        return $this->json(
            data: UserResponseDTO::fromUser($result->user)->toArray(),
            status: JsonResponse::HTTP_CREATED,
        );
    }

    #[Route('/{id<\d+>}', methods: ['GET'])]
    public function show(int $id, UserRepository $users): JsonResponse
    {
        $user = $users->get($id);
        $this->denyAccessUnlessGranted(UserVoter::VIEW, $user);

        return $this->json(UserResponseDTO::fromUser($user)->toArray());
    }

    #[Route('/{id<\d+>}', methods: ['PATCH'])]
    public function update(
        int $id,
        #[MapRequestPayload(validationFailedStatusCode: JsonResponse::HTTP_BAD_REQUEST)]
        UpdateUserRequest $request,
        UpdateUser $updateUser,
        UserRepository $users
    ): JsonResponse {
        $targetUser = $users->get($id);
        $this->denyAccessUnlessGranted(UserVoter::UPDATE, $targetUser);

        $user = $updateUser->execute(new UpdateUserInput(
            userId: $id,
            login: $request->login(),
            phone: $request->phone(),
            role: $request->role(),
        ));

        return $this->json(UserResponseDTO::fromUser($user)->toArray());
    }

    #[Route('/{id<\d+>}/password', methods: ['PATCH'])]
    public function changePassword(
        int $id,
        #[MapRequestPayload(validationFailedStatusCode: JsonResponse::HTTP_BAD_REQUEST)]
        ChangeUserPasswordRequest $request,
        ChangeUserPassword $changeUserPassword,
        UserRepository $users
    ): JsonResponse {
        $targetUser = $users->get($id);
        $this->denyAccessUnlessGranted(UserVoter::UPDATE, $targetUser);

        $user = $changeUserPassword->execute(new ChangeUserPasswordInput(
            userId: $id,
            currentPassword: $request->currentPassword(),
            newPassword: $request->newPassword(),
            confirmation: $request->confirmation(),
        ));

        return $this->json(UserResponseDTO::fromUser($user)->toArray());
    }

    #[Route('/{id<\d+>}', methods: ['DELETE'])]
    public function delete(int $id, DeleteUser $deleteUser, UserRepository $users): JsonResponse
    {
        $targetUser = $users->get($id);
        $this->denyAccessUnlessGranted(UserVoter::DELETE, $targetUser);

        $deleteUser->execute($id);

        return $this->json(null, JsonResponse::HTTP_NO_CONTENT);
    }
}
