<?php

namespace App\Controller;

use App\Entity\Author;
use App\Repository\AuthorRepository;
use App\Stats\AuthorStats;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AuthorController extends AbstractController
{
    #[Route('/authors', name: 'app_author_index', methods: ['GET'])]
    public function index(AuthorRepository $authorRepository): Response
    {
        return $this->render('author/index.html.twig', [
            'authors' => $authorRepository->findAllWithBooks(),
        ]);
    }

    #[Route('/authors/{id}', name: 'app_author_show', methods: ['GET'])]
    public function show(Author $author, AuthorStats $authorStats): Response
    {
        return $this->render('author/show.html.twig', [
            'author' => $author,
            'bookCount' => $authorStats->bookCount($author),
        ]);
    }
}
