<?php

namespace App\Messenger\Message;

use Symfony\Component\Messenger\Attribute\AsMessage;

#[AsMessage('async')]
final class CreateLoanCommand
{
    public function __construct(
        public readonly int $bookId,
        public readonly int $userId,
    ) {}
}
