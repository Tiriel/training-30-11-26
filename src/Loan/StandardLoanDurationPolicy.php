<?php

namespace App\Loan;

use App\Entity\User;

final class StandardLoanDurationPolicy implements LoanDurationPolicyInterface
{
    public function getDurationDays(User $user): int
    {
        return 14;
    }
}
