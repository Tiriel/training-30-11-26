<?php

namespace App\EventListener;

use App\Event\LoanCreatedEvent;
use App\Messenger\Message\SendLoanConfirmationEmail;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsEventListener]
readonly class LoanCreatedListener
{
    public function __construct(private MessageBusInterface $bus) {}

    public function __invoke(LoanCreatedEvent $event): void
    {
        $this->bus->dispatch(
            new SendLoanConfirmationEmail($event->loan->getId())
        );
    }
}
