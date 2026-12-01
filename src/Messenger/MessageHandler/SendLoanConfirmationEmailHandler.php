<?php

namespace App\Messenger\MessageHandler;

use App\Messenger\Message\SendLoanConfirmationEmail;
use App\Repository\LoanRepository;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Mime\Email;

#[AsMessageHandler]
final class SendLoanConfirmationEmailHandler{
    public function __construct(
        private LoanRepository $loans,
        private MailerInterface $mailer,
    ) {}

    public function __invoke(SendLoanConfirmationEmail $message): void
    {
        $loan = $this->loans->find($message->loanId);
        if (null === $loan) {
            return; // deleted since dispatch: nothing to confirm
        }

        $this->mailer->send((new Email())
            ->from('library@example.com')
            ->to($loan->getUser()->getEmail())
            ->subject('Your loan is confirmed')
            ->text("You borrowed \"{$loan->getBook()->getTitle()}\"."));
    }
}
