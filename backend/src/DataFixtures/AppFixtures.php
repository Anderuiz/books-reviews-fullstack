<?php

namespace App\DataFixtures;

use App\Entity\Book;
use App\Entity\Review;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        /*
        |--------------------------------------------------------------------------
        | BOOK 1
        |--------------------------------------------------------------------------
        */
        $book1 = (new Book())
            ->setTitle('El Arte de Programar')
            ->setAuthor('Donald Knuth')
            ->setpublished_year(1968);

        $manager->persist($book1);

        /*
        |--------------------------------------------------------------------------
        | BOOK 2
        |--------------------------------------------------------------------------
        */
        $book2 = (new Book())
            ->setTitle('Clean Code')
            ->setAuthor('Robert C. Martin')
            ->setpublished_year(2008);

        $manager->persist($book2);

        /*
        |--------------------------------------------------------------------------
        | BOOK 3
        |--------------------------------------------------------------------------
        */
        $book3 = (new Book())
            ->setTitle('The Pragmatic Programmer')
            ->setAuthor('Andrew Hunt')
            ->setpublished_year(1999);

        $manager->persist($book3);

        /*
        |--------------------------------------------------------------------------
        | REVIEWS (mínimo 6)
        |--------------------------------------------------------------------------
        */

        $reviews = [
            // Book 1
            [$book1, 5, 'Obra maestra absoluta'],
            [$book1, 4, 'Muy técnico pero excelente'],

            // Book 2
            [$book2, 5, 'Todo desarrollador debería leerlo'],
            [$book2, 4, 'Muy práctico y claro'],

            // Book 3
            [$book3, 5, 'Consejos atemporales'],
            [$book3, 4, 'Muy recomendable'],
        ];

        foreach ($reviews as [$book, $rating, $comment]) {
            $review = (new Review())
                ->setBook($book)
                ->setRating($rating)
                ->setComment($comment);

            $manager->persist($review);
        }

        $manager->flush();
    }
}