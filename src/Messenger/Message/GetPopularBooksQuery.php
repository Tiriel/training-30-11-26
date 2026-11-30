<?php

namespace App\Messenger\Message;


use Symfony\Component\Messenger\Attribute\AsMessage;

#[AsMessage('sync')]
final class GetPopularBooksQuery
{
    public function __construct(
        public readonly int $limit = 10,
    ) {}
}
