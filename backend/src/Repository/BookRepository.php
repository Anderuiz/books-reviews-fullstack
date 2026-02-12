<?php

namespace App\Repository;

use App\Entity\Book;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class BookRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }

    /**
     * Retorna todos los libros con promedio y cantidad de reviews
     * usando DQL + AVG + GROUP BY
     */
    public function findAllWithAverage(): array
    {
        return $this->createQueryBuilder('b')
            ->leftJoin('b.reviews', 'r')
            ->addSelect('AVG(r.rating) AS average_rating')
            ->addSelect('COUNT(r.id) AS reviewsCount')
            ->groupBy('b.id')
            ->getQuery()
            ->getResult();
    }
}