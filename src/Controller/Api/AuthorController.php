<?php

namespace App\Controller\Api;

use App\Entity\Author;
use App\Serialization\Registry\AuthorRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;

final class AuthorController extends AbstractController
{
    #[Route('/api/authors/{id}', methods: ['GET'])]
    public function show(Author $author, SerializerInterface $serializer): JsonResponse
    {
        //return $this->json($author, context: [
        //    AbstractNormalizer::GROUPS => AuthorRegistry::DETAILS,
        //]);

        return new JsonResponse($serializer->serialize($author, 'json', [
            AbstractNormalizer::GROUPS => [AuthorRegistry::DETAILS],
        ]), json: true);
    }
}
