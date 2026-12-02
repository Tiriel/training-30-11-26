<?php

namespace App\Command;

use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Contracts\HttpClient\HttpClientInterface;

#[AsCommand(
    name: 'app:books:covers',
    description: 'Add a short description for your command',
)]
class BooksCoversCommand{
    public function __construct(
        private readonly BookRepository $bookRepository,
        private readonly EntityManagerInterface $em,
        #[Target('open_library.covers')]
        private readonly HttpClientInterface $covers,
    ) {
    }

    public function __invoke(
        SymfonyStyle $io,
        #[Option('Max number of books to process')] int $limit = 20,
    ): int {
        $responses = [];
        foreach ($this->bookRepository->listWithoutCover($limit) as $book) {
            $responses[] = $this->covers->request('HEAD', "b/isbn/{$book->getIsbn()}-M.jpg", [
                'query' => ['default' => 'false'],
                'user_data' => $book,
            ]);
        }

        $found = 0;
        foreach ($this->covers->stream($responses) as $response => $chunk) {
            if (!$chunk->isFirst()) {
                continue;
            }
            if (200 === $response->getStatusCode()) {
                $url = strtok($response->getInfo('original_url'), '?');
                $book = $response->getInfo('user_data');
                $book->setCoverUrl($url);
                ++$found;
            }
            $response->cancel();
        }

        $this->em->flush();
        $io->success(sprintf("Ok! %d covers found.", $found));

        return Command::SUCCESS;
    }
}
