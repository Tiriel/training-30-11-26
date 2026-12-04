<?php

namespace App\Loan;

use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag]
interface LoanDurationPolicyInterface
{
    public function getDurationDays(): int;
}
