<?php

namespace App\Controller;

use App\Repository\BookRepository;
use Symfony\Bundle\FrameworkBundle\Controller\ControllerHelper;
use Symfony\Component\DependencyInjection\Attribute\AutowireMethodOf;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\HttpKernel\Attribute\Cache;
use Symfony\Component\Routing\Attribute\Route;

#[AsController]
#[Cache(maxage: 3600, public: true)]
#[Route('/latest', name: 'app_books_latest', methods: ['GET'])]
class LatestBooksController
{
    public function __construct(
        #[AutowireMethodOf(ControllerHelper::class)]
        private readonly \Closure $render
    ) {}

    public function __invoke(BookRepository $bookRepository)
    {
        return ($this->render)('includes/latest.html.twig', [
            'latest' => $bookRepository->listLatestBooks()
        ]);
    }
}
