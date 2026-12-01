<?php

namespace App\Loan;

use App\Entity\Book;
use App\Entity\Loan;
use App\Entity\User;
use Symfony\Component\DependencyInjection\Attribute\AsDecorator;
use Symfony\Component\DependencyInjection\Attribute\WhenNot;

#[WhenNot('prod')]
#[AsDecorator(LoanManagerInterface::class, priority: 5)]
class SentryTraceLoanManager implements LoanManagerInterface
{
    public function __construct(
        private readonly LoanManagerInterface $inner,
    ) {}


    public function createLoan(User $user, Book $book): Loan
    {
        // Send to Sentry

        return $this->inner->createLoan($user, $book);
    }

    public function returnLoan(Loan $loan): void
    {
        $this->inner->returnLoan($loan);
    }
}
