<?php

namespace App\Stats;

use App\Entity\Author;
use App\Repository\BookRepository;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

final class AuthorStats
{
    public function __construct(
        private readonly CacheInterface $cache,
        private readonly BookRepository $bookRepository,
    ) {
    }

    public function bookCount(Author $author): int
    {
        return $this->cache->get(
            "author.{$author->getId()}.book_count",
            function (ItemInterface $item) use ($author): int {
                $item->expiresAfter(86400);

                return $this->bookRepository->getBookCount($author);
            }
        );
    }

    public function forget(Author $author): void
    {
        $this->cache->delete("author.{$author->getId()}.book_count");
    }
}
