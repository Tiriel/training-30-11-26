<?php

namespace App\Loan;

use App\Entity\User;
use App\Loan\LoanDurationPolicyInterface;
use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;

#[AsTaggedItem('ROLE_LIBRARIAN')]
class LibrarianLoanDurationPolicy implements LoanDurationPolicyInterface
{
    public function getDurationDays(): int
    {
        return 21;
    }
}
