<?php

namespace App\Controller\Api;

use App\Entity\Book;
use App\Repository\BookRepository;
use App\Serialization\Registry\BookRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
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
    public function detail(
        Book $book, Request $request, #[Target('api.serializer')] SerializerInterface $serializer,
    ): JsonResponse {
        $response = new JsonResponse();
        $version = $book->getUpdatedAt()?->getTimestamp() ?? 0;
        $response
            ->setEtag(sha1("book:detail|{$version}"), weak: true)
            ->setLastModified($book->getUpdatedAt())
            ->setPublic()->setMaxAge(300);

        if ($response->isNotModified($request)) {
            return $response;
        }

        $response->setJson($serializer->serialize($book, 'json', ['groups' => ['book:detail']]));

        return $response;
    }
}
