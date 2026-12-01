<?php

namespace App\Messenger\Message;

use Symfony\Component\Messenger\Attribute\AsMessage;

#[AsMessage('async')]
final class SendLoanConfirmationEmail
{
    public function __construct(public readonly int $loanId) {}
}
