<?php

namespace App\Message;

use Symfony\Component\Messenger\Attribute\AsMessage;

#[AsMessage('async')]
final class IndexBookMessage
{
    public function __construct(
        public readonly int $bookId,
    ) {}
}
