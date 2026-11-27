<?php

namespace App\Loan;

use App\Entity\User;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;

#[AsAlias()]
final class StandardLoanDurationPolicy implements LoanDurationPolicyInterface
{
    public function getDurationDays(User $user): int
    {
        return 14;
    }
}
