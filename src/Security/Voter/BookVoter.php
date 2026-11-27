<?php

namespace App\Security\Voter;

use App\Entity\Book;
use App\Entity\User;
use App\Repository\LoanRepository;
use App\Security\Permission\BookPermission;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

final class BookVoter extends Voter
{
    public function __construct(
        private readonly AuthorizationCheckerInterface $checker,
        private readonly LoanRepository $loans,
    ) {}

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [
                BookPermission::EDIT_DETAILS,
                BookPermission::CHANGE_AVAILABILITY,
            ], true)
            && $subject instanceof Book;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $user = $token->getUser();

        if (!$user instanceof User) {
            $vote?->addReason('The user must be logged in to access this resource.');

            return false;
        }

        return match ($attribute) {
            BookPermission::EDIT_DETAILS =>
                $this->checker->isGranted('ROLE_LIBRARIAN') || $subject->getAddedBy() === $user,
            // A book not yet persisted (/new form) has no id, hence no loan:
            // don't pass it to the query, Doctrine rejects an entity without an identifier
            BookPermission::CHANGE_AVAILABILITY =>
                $this->checker->isGranted('ROLE_LIBRARIAN')
                    && (null === $subject->getId() || !$this->loans->hasActiveLoanForBook($subject)),
            default => false,
        };
    }
}
