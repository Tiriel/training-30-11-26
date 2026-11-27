<?php

namespace App\Repository;

use App\Entity\Book;
use App\Entity\Loan;
use App\Loan\LoanStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Loan>
 */
class LoanRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Loan::class);
    }

    public function hasActiveLoanForBook(Book $book): bool
    {
        // select('1') + setMaxResults(1): existence check, the database stops at the first row
        return (bool) $this->createQueryBuilder('l')
            ->select('1')
            ->andWhere('l.book = :book')->setParameter('book', $book)
            ->andWhere('l.status = :active')->setParameter('active', LoanStatus::Active)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
