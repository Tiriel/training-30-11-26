<?php

namespace App\Repository;

use App\Entity\Author;
use App\Entity\Book;
use App\Entity\Loan;
use App\Search\BookSearchCriteria;
use App\Search\BookSortColumn;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Query\Expr\Join;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;
use function Doctrine\ORM\QueryBuilder;

/**
 * @extends ServiceEntityRepository<Book>
 */
class BookRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }

    /**
     * @return Paginator<Book>
     */
    public function search(
        BookSearchCriteria $criteria,
        int $page = 1,
        int $perPage = 10,
    ): Paginator {
        $qb = $this->createQueryBuilder('b');

        // Authors join: needed for the author filter OR to sort by author
        // (innerJoin without addSelect → book.authors is not truncated when displayed)
        if ($criteria->author || $criteria->sort === BookSortColumn::Author) {
            $qb->innerJoin('b.authors', 'a');
        }

        if ($criteria->q) {
            $qb->andWhere('b.title LIKE :q')
                ->setParameter('q', '%'.$criteria->q.'%');
        }

        if ($criteria->author) {
            $qb->andWhere('a.name LIKE :author')
                ->setParameter('author', '%'.$criteria->author.'%');
        }

        if ($criteria->genre) {
            $qb->innerJoin('b.genres', 'g')
                ->andWhere('g.id = :gid')
                ->setParameter('gid', $criteria->genre);
        }

        if ($criteria->available) {
            $qb->andWhere('b.available = true');
        }

        // The enum acts as an allowlist: only its values can reach orderBy()
        $sortField = $criteria->sort === BookSortColumn::Author
            ? 'a.name'
            : "b.{$criteria->sort->value}";

        $direction = strtolower($criteria->direction) === 'desc' ? 'DESC' : 'ASC';

        $qb->orderBy($sortField, $direction)
            ->setFirstResult(($page - 1) * $perPage)
            ->setMaxResults($perPage);

        // Paginator handles COUNT and LIMIT correctly even with joins
        return new Paginator($qb);
    }

    public function listWithoutCover(int $limit): array
    {
        $qb = $this->createQueryBuilder('b');

        return $qb->andWhere($qb->expr()->isNull('b.coverUrl'))
            ->andWhere($qb->expr()->isNotNull('b.isbn'))
            ->setMaxResults($limit)
            ->getQuery()->getResult();
    }

    /** @return list<Book> */
    public function listUncheckedForSummary(int $limit): array
    {
        return $this->createQueryBuilder('book')
            ->where('book.summary IS NULL')
            ->andWhere('book.summaryCheckedAt IS NULL')
            ->andWhere('book.isbn IS NOT NULL')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function listLatestBooks(): iterable
    {
        return $this->createQueryBuilder('b')
            ->orderBy('b.id', 'DESC')
            ->setMaxResults(5)
            ->getQuery()
            ->getResult();
    }

    public function getBookCount(Author $author): int
    {
        $qb = $this->createQueryBuilder('b');

        return $qb->select($qb->expr()->count('b.id'))
            ->andWhere($qb->expr()->isMemberOf(':author', 'b.authors'))
            ->setParameter('author', $author->getId())
            ->getQuery()
            ->getSingleScalarResult();
    }

    /** @return list<Book> */
    public function listPopular(int $limit = 10): array
    {
        return $this->createQueryBuilder('book')
            ->addSelect('COUNT(loan) AS HIDDEN loanCount')
            ->leftJoin(Loan::class, 'loan', Join::WITH, 'loan.book = book')
            ->groupBy('book.id')
            ->orderBy('loanCount', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()->getResult();
    }

    public function listSharingAuthors(Book $book, int $limit): array
    {
        $qb = $this->createQueryBuilder('b');

        return $qb->innerJoin('b.authors', 'a')
            ->addSelect('COUNT(a.id) AS HIDDEN shared')
            ->andwhere($qb->expr()->in('a', ':authors'))
            ->andwhere($qb->expr()->neq('b', ':book'))
            ->setParameter('authors', $book->getAuthors())
            ->setParameter('book', $book)
            ->groupBy('b.id')
            ->orderBy('shared', 'DESC')
            ->addOrderBy('b.title', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function listSharingGenres(Book $book, int $limit): array
    {
        $qb = $this->createQueryBuilder('b');

        return $qb->innerJoin('b.genres', 'g')
            ->addSelect('COUNT(g.id) AS HIDDEN shared')
            ->andwhere($qb->expr()->in('g', ':genres'))
            ->andwhere($qb->expr()->neq('b', ':book'))
            ->setParameter('genres', $book->getGenres())
            ->setParameter('book', $book)
            ->groupBy('b.id')
            ->orderBy('shared', 'DESC')
            ->addOrderBy('b.title', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
