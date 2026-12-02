<?php

namespace App\Controller;

use App\Entity\Book;
use App\Repository\BookRepository;
use App\Repository\GenreRepository;
use App\Search\BookSearchCriteria;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\Cache;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;

final class BookController extends AbstractController
{
    private const int PER_PAGE = 10;

    #[Route('/books', name: 'app_book_index', methods: ['GET'])]
    public function index(
        Request $request,
        BookRepository $bookRepository,
        GenreRepository $genreRepository,
        #[MapQueryString] BookSearchCriteria $criteria = new BookSearchCriteria(),
    ): Response {
        // max(1, …): a tampered ?page=0 or ?page=-3 falls back to page 1
        $page = max(1, $request->query->getInt('page', 1));
        $paginator = $bookRepository->search($criteria, $page, self::PER_PAGE);

        return $this->render('book/index.html.twig', [
            'books'    => $paginator,
            'criteria' => $criteria,
            'genres'   => $genreRepository->findAll(),
            'page'     => $page,
            'lastPage' => max(1, (int) ceil($paginator->count() / self::PER_PAGE)),
        ]);
    }

    // {slug:book}: the EntityValueResolver looks the Book up by its slug column (automatic 404)
    #[Cache(maxage: 300, public: true, lastModified: 'book.getUpdatedAt()')]
    #[Route('/books/{slug:book}', name: 'app_book_show', methods: ['GET'])]
    public function show(Book $book): Response
    {
        return $this->render('book/show.html.twig', [
            'book' => $book,
        ]);
    }
}
