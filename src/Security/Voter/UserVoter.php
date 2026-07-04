<?php

namespace App\Security\Voter;

use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * @extends Voter<string, User|null>
 */
final class UserVoter extends Voter
{
    public const CREATE = 'USER_CREATE';
    public const UPDATE = 'USER_UPDATE';
    public const DELETE = 'USER_DELETE';
    public const VIEW = 'USER_VIEW';

    protected function supports(string $attribute, mixed $subject): bool
    {
        if (!in_array($attribute, [self::CREATE, self::UPDATE, self::DELETE, self::VIEW], true)) {
            return false;
        }

        return self::CREATE === $attribute || $subject instanceof User;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $actor = $token->getUser();

        if (!$actor instanceof User) {
            return false;
        }

        if ($actor->isRoot()) {
            return true;
        }

        return match ($attribute) {
            self::VIEW => true,
            self::UPDATE => $subject instanceof User && $actor->isSameUser($subject),
            self::CREATE,
            self::DELETE => false,
            default => false,
        };
    }
}
