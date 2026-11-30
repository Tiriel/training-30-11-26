<?php

namespace App\Messenger\MessageHandler;

use App\Messenger\Message\IndexBookMessage;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use function Symfony\Component\Clock\now;

#[AsMessageHandler]
final class IndexBookMessageHandler{
    public function __construct(
        private readonly BookRepository $bookRepository,
        private readonly EntityManagerInterface $entityManager,
        private readonly LoggerInterface $logger,
    ) {}

    public function __invoke(IndexBookMessage $message): void
    {
        $book = $this->bookRepository->find($message->bookId);
        if (null === $book) {
            $this->logger->error('Book not found');

            return;
        }

        $book->setIndexedAt(now());
        $this->entityManager->flush();
        $this->logger->info('Indexed new book', ['title' => $book->getTitle()]);
    }
}
