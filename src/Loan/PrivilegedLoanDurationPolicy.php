<?php

namespace App\Loan;

use App\Entity\User;
use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;

#[AsTaggedItem('ROLE_ADMIN')]
final class PrivilegedLoanDurationPolicy implements LoanDurationPolicyInterface
{
    public function getDurationDays(): int
    {
        return 30;
    }
}
