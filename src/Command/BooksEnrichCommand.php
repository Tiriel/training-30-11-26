<?php

namespace App\Command;

use Acme\OpenLibraryBundle\OpenLibraryClient;
use App\Entity\Book;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Command\LockableTrait;

#[AsCommand(
    name: 'app:books:enrich',
    description: 'Add a short description for your command',
)]
class BooksEnrichCommand{
    use LockableTrait;

    public function __construct(
        private readonly OpenLibraryClient $openLibrary,
        private readonly BookRepository $bookRepository,
        private readonly EntityManagerInterface $entityManager,
    ) {}

    public function __invoke(#[Option] int $limit = 10): int
    {
        if (!$this->lock()) {
            return Command::FAILURE; // another run is still going
        }
        $books = $this->bookRepository->listUncheckedForSummary($limit);
        $byIsbn = array_combine(array_map(fn (Book $book) => $book->getIsbn(), $books), $books);
        foreach ($this->openLibrary->summariesFor(array_keys($byIsbn)) as $isbn => $summary) {
            if (null !== $summary) {
                $byIsbn[$isbn]->setSummary($summary);
            }
        }
        foreach ($books as $book) {
            $book->setSummaryCheckedAt(new \DateTimeImmutable());
        }
        $this->entityManager->flush();
        return Command::SUCCESS;
    }
}
