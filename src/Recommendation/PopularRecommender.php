<?php

namespace App\Recommendation;

use App\Entity\Book;
use App\Repository\BookRepository;

final class PopularRecommender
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
            ->listPopular($this->limit);
    }
}
