<?php

namespace App\Loan;

use App\Entity\User;
use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;

#[AsTaggedItem('ROLE_USER')]
final class StandardLoanDurationPolicy implements LoanDurationPolicyInterface
{
    public function getDurationDays(): int
    {
        return 14;
    }
}
