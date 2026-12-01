<?php

namespace App\Controller\Api;

use App\Entity\Book;
use App\Repository\BookRepository;
use App\Serialization\Registry\BookRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;

final class BookController extends AbstractController
{
    #[Route('/api/books', name: 'api_books_list', methods: ['GET'])]
    public function list(BookRepository $bookRepository, #[Target('api.serializer')] SerializerInterface $serializer): JsonResponse
    {
        return new JsonResponse($serializer->serialize($bookRepository->findAll(), 'json', [
            AbstractNormalizer::GROUPS => BookRegistry::LIST,
        ]), json: true);
    }

    #[Route('/api/books/{slug:book}', name: 'api_books_detail', requirements: ['slug' => Requirement::ASCII_SLUG], methods: ['GET'])]
    public function detail(Book $book): JsonResponse
    {
        return $this->json($book, context: [
            AbstractNormalizer::GROUPS => BookRegistry::DETAILS,
        ]);
    }
}
