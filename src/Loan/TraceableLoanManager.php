<?php

namespace App\Loan;

use App\Entity\Book;
use App\Entity\Loan;
use App\Entity\User;
use App\Loan\LoanManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\AsDecorator;

#[AsDecorator(LoanManagerInterface::class, priority: 10)]
class TraceableLoanManager implements LoanManagerInterface
{
    public function __construct(
        private readonly LoanManagerInterface $inner,
        private readonly LoggerInterface $logger,
    ) {}

    public function createLoan(User $user, Book $book): Loan
    {
        $this->logger->info('Creating new loan', [
            'user' => $user->getId(),
            'book' => $book->getId(),
        ]);

        $loan = $this->inner->createLoan($user, $book);

        $this->logger->info('Created new loan', [
            'loan' => $loan->getId(),
        ]);

        return $loan;
    }

    public function returnLoan(Loan $loan): void
    {
        $this->inner->returnLoan($loan);
    }
}
