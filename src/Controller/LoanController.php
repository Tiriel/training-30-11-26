<?php

namespace App\Controller;

use App\Entity\Book;
use App\Entity\Loan;
use App\Loan\LoanManagerInterface;
use App\Repository\LoanRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/loans')]
#[IsGranted('ROLE_USER')]
class LoanController extends AbstractController
{
    #[Route('', name: 'app_loans', methods: ['GET'])]
    public function index(LoanRepository $loans): Response
    {
        return $this->render('loan/index.html.twig', [
            'loans' => $loans->findBy(['user' => $this->getUser()], ['loanDate' => 'DESC']),
        ]);
    }

    // POST only: borrowing changes state, never through a plain GET link
    #[Route('/new/{id}', name: 'app_loan_new', methods: ['POST'])]
    public function new(Book $book, LoanManagerInterface $manager): Response
    {
        try {
            $manager->createLoan($this->getUser(), $book);
            $this->addFlash('success', 'Book loaned.');
        } catch (\RuntimeException $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('app_book_index');
    }

    #[Route('/{id}/return', name: 'app_loan_return', methods: ['POST'])]
    public function return(Loan $loan, LoanManagerInterface $manager): Response
    {
        // Ownership check: users can only return their own loans
        if ($loan->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You can only return your own loans.');
        }

        try {
            $manager->returnLoan($loan);
            $this->addFlash('success', 'Book returned.');
        } catch (\RuntimeException $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('app_loans');
    }
}
