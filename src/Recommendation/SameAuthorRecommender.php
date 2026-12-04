<?php

namespace App\Recommendation;

use App\Entity\Book;
use App\Repository\BookRepository;

final class SameAuthorRecommender
    implements RecommenderInterface
{
    public function __construct(
        private readonly BookRepository $books,
        private readonly int $limit,
    ) {
    }

    public function recommend(Book $book): array
    {
        return $this->books
            ->listSharingAuthors($book, $this->limit);
    }
}
