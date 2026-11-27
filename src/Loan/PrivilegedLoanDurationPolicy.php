<?php

namespace App\Loan;

use App\Entity\User;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;

final class PrivilegedLoanDurationPolicy implements LoanDurationPolicyInterface
{
    public function __construct(private AuthorizationCheckerInterface $checker) {}

    public function getDurationDays(User $user): int
    {
        return $this->checker->isGranted('ROLE_ADMIN') ? 30 : 14;
    }
}
