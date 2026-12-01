<?php

namespace App\Loan;

use App\Entity\Book;
use App\Entity\Loan;
use App\Entity\User;
use App\Event\LoanCreatedEvent;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

#[AsAlias]
class LoanManager implements LoanManagerInterface
{
    public function __construct(          // 1. Dependencies
        private EntityManagerInterface $em,
        private EventDispatcherInterface $events,
        private LoanDurationPolicyInterface $policy,
    ) {}

    public function createLoan(User $user, Book $book): Loan  // 2. Domain verb
    {
        // 3. Business rule guard
        if (!$book->isAvailable()) {
            throw new \RuntimeException('Book is not available for loan');
        }

        // A single "now": loanDate and dueDate start from the same instant
        $now = new \DateTimeImmutable();

        // The policy (picked via #[AsAlias]) decides the duration based on the user
        $duration = $this->policy->getDurationDays($user);

        $loan = (new Loan())
            ->setUser($user)
            ->setBook($book)
            ->setLoanDate($now)
            ->setDueDate($now->modify("+{$duration} days"))
            ->setStatus(LoanStatus::Active);

        // Flip book availability
        $book->setAvailable(false);

        // 4. Side effects
        $this->em->persist($loan);
        $this->em->flush();

        // After flush(): the loan id is known when the listener reads it
        $this->events->dispatch(new LoanCreatedEvent($loan));

        return $loan;
    }

    public function returnLoan(Loan $loan): void  // 2. Domain verb
    {
        // 3. Business rule guard: a second return would free a book someone else may have borrowed since
        if ($loan->getStatus() === LoanStatus::Returned) {
            throw new \RuntimeException('Loan has already been returned');
        }

        $loan->setReturnDate(new \DateTimeImmutable())
             ->setStatus(LoanStatus::Returned);

        // Flip book availability back
        $loan->getBook()->setAvailable(true);

        // 4. Side effects
        $this->em->flush();
    }
}
