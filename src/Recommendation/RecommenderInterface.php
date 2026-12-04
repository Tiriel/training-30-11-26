<?php

namespace App\Recommendation;

use App\Entity\Book;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag('app.recommender')]
interface RecommenderInterface
{
    /** @return list<Book> */
    public function recommend(Book $book): array;
}

