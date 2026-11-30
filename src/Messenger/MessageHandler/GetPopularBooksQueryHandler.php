<?php

namespace App\Messenger\MessageHandler;

use App\Entity\Book;
use App\Entity\Loan;
use App\Messenger\Message\GetPopularBooksQuery;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\Expr\Join;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'query.bus')]
final class GetPopularBooksQueryHandler{
    public function __construct(private readonly EntityManagerInterface $manager) {}

    public function __invoke(GetPopularBooksQuery $q): array
{
        return $this->manager->createQueryBuilder()
            ->select('book')->from(Book::class, 'book')
            ->addSelect('COUNT(loan) AS HIDDEN loans')
            ->leftJoin(Loan::class, 'loan', Join::WITH,
                'loan.book = book')
            ->groupBy('book.id')
            ->orderBy('loans', 'DESC')
            ->setMaxResults($q->limit)
            ->getQuery()->getResult();
    }
}
