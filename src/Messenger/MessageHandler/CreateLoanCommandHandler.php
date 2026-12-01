<?php

namespace App\Messenger\MessageHandler;

use App\Loan\LoanManagerInterface;
use App\Messenger\Message\CreateLoanCommand;
use App\Repository\BookRepository;
use App\Repository\UserRepository;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'command.bus')]
final class CreateLoanCommandHandler{
    public function __construct(
        private readonly LoanManagerInterface $loanManager,
        private readonly UserRepository $userRepository,
        private readonly BookRepository $bookRepository,
    ) {}

    public function __invoke(CreateLoanCommand $message): void
    {
        $this->loanManager->createLoan(
            $this->userRepository->find($message->userId),
            $this->bookRepository->find($message->bookId),
        );
    }
}
