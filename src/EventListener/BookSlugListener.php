<?php

namespace App\EventListener;

use App\Entity\Book;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Events;
use Symfony\Component\String\Slugger\SluggerInterface;

#[AsEntityListener(event: Events::prePersist, entity: Book::class)]
#[AsEntityListener(event: Events::preUpdate, entity: Book::class)]
class BookSlugListener
{
    public function __construct(private SluggerInterface $slugger) {}

    public function prePersist(Book $book): void
    {
        $book->setSlug($this->slugger->slug($book->getTitle())->lower()->toString());
    }

    public function preUpdate(Book $book): void
    {
        $this->prePersist($book);
    }
}
