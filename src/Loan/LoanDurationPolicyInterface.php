<?php

namespace App\Loan;

use App\Entity\User;

interface LoanDurationPolicyInterface
{
    public function getDurationDays(User $user): int;
}
