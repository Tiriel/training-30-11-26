<?php

namespace App\Controller\Admin;

use App\Entity\Book;
use App\Form\BookType;
use App\Messenger\Message\IndexBookMessage;
use App\Repository\BookRepository;
use App\Security\Permission\BookPermission;
use App\Serialization\Registry\BookRegistry;
use App\Stats\AuthorStats;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;

class BookController extends AbstractController
{
    #[Route('/admin/books', name: 'app_admin_books', methods: ['GET'])]
    #[IsGranted('ROLE_LIBRARIAN')]
    public function index(BookRepository $bookRepository): Response
    {
        return $this->render('admin/books/index.html.twig', [
            'books' => $bookRepository->findAll(),
        ]);
    }

    // Single method handling both creation AND edition
    #[Route('/admin/books/new', name: 'app_admin_book_new', methods: ['GET', 'POST'])]
    #[Route('/admin/books/{id}/edit', name: 'app_admin_book_edit', methods: ['GET', 'POST'])]
    public function save(
        Request $request,
        EntityManagerInterface $em,
        MessageBusInterface $messageBus,
        AuthorStats $authorStats,
        ?Book $book = null, // null for new, Book for edit
    ): Response {
        // Capture new vs edit before ??= replaces the null
        $isNew = $book === null;

        // Dual route: the required permission depends on the action (creation vs edition)
        $isNew
            ? $this->denyAccessUnlessGranted('ROLE_LIBRARIAN')
            : $this->denyAccessUnlessGranted(BookPermission::EDIT_DETAILS, $book);

        // New book → create an empty object
        $book ??= new Book();

        $form = $this->createForm(BookType::class, $book, [
            'can_change_availability' => $this->isGranted(BookPermission::CHANGE_AVAILABILITY, $book),
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($isNew) {
                $book->setAddedBy($this->getUser());
            }
            $book->setUpdatedAt(new \DateTimeImmutable());
            $em->persist($book);
            $em->flush();

            if ($isNew) {
                $messageBus->dispatch(new IndexBookMessage($book->getId()));

                foreach ($book->getAuthors() as $author) {
                    $authorStats->forget($author);
                }
            }

            $this->addFlash(
                'success',
                $isNew ? 'Book created.' : 'Book updated.'
            );

            return $this->redirectToRoute('app_book_index');
        }

        return $this->render('admin/book/save.html.twig', [
            'form'  => $form,
            'isNew' => $isNew,
        ]);
    }

    #[Route('/admin/books.csv', methods: ['GET'])]
    public function export(BookRepository $books, #[Target('csv_export.serializer')] SerializerInterface $serializer): Response
    {
        $csv = $serializer->serialize($books->findAll(), 'csv', [
            AbstractNormalizer::GROUPS => BookRegistry::EXPORT,
        ]);

        return new Response($csv, headers: [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="catalogue.csv"',
        ]);
    }
}
