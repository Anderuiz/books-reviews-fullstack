<?php

namespace App\Controller\Api;

use App\Entity\Book;
use App\Entity\Review;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/books')]
class BookController extends AbstractController
{
    /*
    |--------------------------------------------------------------------------
    | GET ALL BOOKS (with average + count)
    |--------------------------------------------------------------------------
    */
    #[Route('', methods: ['GET'])]
    public function index(BookRepository $bookRepository): JsonResponse
    {
        $results = $bookRepository->createQueryBuilder('b')
            ->select(
                'b.id',
                'b.title',
                'b.author',
                'b.published_year',
                'AVG(r.rating) AS average_rating',
                'COUNT(r.id) AS reviewsCount'
            )
            ->leftJoin('b.reviews', 'r')
            ->groupBy('b.id')
            ->getQuery()
            ->getResult();

        $data = array_map(static fn ($row) => [
            'id' => (int) $row['id'],
            'title' => $row['title'],
            'author' => $row['author'],
            'published_year' => (int) $row['published_year'],
            'average_rating' => $row['average_rating'] !== null
                ? round((float) $row['average_rating'], 2)
                : null,
            'reviewsCount' => (int) $row['reviewsCount'],
        ], $results);

        return new JsonResponse($data, Response::HTTP_OK);
    }

    /*
    |--------------------------------------------------------------------------
    | GET ONE BOOK
    |--------------------------------------------------------------------------
    */
    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id, BookRepository $bookRepository): JsonResponse
    {
        $result = $bookRepository->createQueryBuilder('b')
            ->select(
                'b.id',
                'b.title',
                'b.author',
                'b.published_year',
                'AVG(r.rating) AS average_rating',
                'COUNT(r.id) AS reviewsCount'
            )
            ->leftJoin('b.reviews', 'r')
            ->where('b.id = :id')
            ->setParameter('id', $id)
            ->groupBy('b.id')
            ->getQuery()
            ->getOneOrNullResult();

        if (!$result) {
            return new JsonResponse(
                ['message' => 'Book not found'],
                Response::HTTP_NOT_FOUND
            );
        }

        return new JsonResponse([
            'id' => (int) $result['id'],
            'title' => $result['title'],
            'author' => $result['author'],
            'published_year' => (int) $result['published_year'],
            'average_rating' => $result['average_rating'] !== null
                ? round((float) $result['average_rating'], 2)
                : null,
            'reviewsCount' => (int) $result['reviewsCount'],
        ], Response::HTTP_OK);
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE BOOK
    |--------------------------------------------------------------------------
    */
    #[Route('', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (
            empty($data['title']) ||
            empty($data['author']) ||
            empty($data['published_year'])
        ) {
            return new JsonResponse(
                ['message' => 'Missing required fields'],
                Response::HTTP_BAD_REQUEST
            );
        }

        $book = (new Book())
            ->setTitle($data['title'])
            ->setAuthor($data['author'])
            ->setpublished_year((int) $data['published_year']);

        $em->persist($book);
        $em->flush();

        return new JsonResponse([
            'id' => $book->getId(),
            'title' => $book->getTitle(),
            'author' => $book->getAuthor(),
            'published_year' => $book->getpublished_year(),
        ], Response::HTTP_CREATED);
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE BOOK
    |--------------------------------------------------------------------------
    */
    #[Route('/{id}', methods: ['PUT'])]
    public function update(
        int $id,
        Request $request,
        BookRepository $bookRepository,
        EntityManagerInterface $em
    ): JsonResponse {
        $book = $bookRepository->find($id);

        if (!$book) {
            return new JsonResponse(
                ['message' => 'Book not found'],
                Response::HTTP_NOT_FOUND
            );
        }

        $data = json_decode($request->getContent(), true);

        $data['title'] ??= $book->getTitle();
        $data['author'] ??= $book->getAuthor();
        $data['published_year'] ??= $book->getpublished_year();

        $book
            ->setTitle($data['title'])
            ->setAuthor($data['author'])
            ->setpublished_year((int) $data['published_year']);

        $em->flush();

        return new JsonResponse([
            'id' => $book->getId(),
            'title' => $book->getTitle(),
            'author' => $book->getAuthor(),
            'published_year' => $book->getpublished_year(),
        ], Response::HTTP_OK);
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE BOOK
    |--------------------------------------------------------------------------
    */
    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(
        int $id,
        BookRepository $bookRepository,
        EntityManagerInterface $em
    ): JsonResponse {
        $book = $bookRepository->find($id);

        if (!$book) {
            return new JsonResponse(
                ['message' => 'Book not found'],
                Response::HTTP_NOT_FOUND
            );
        }

        $em->remove($book);
        $em->flush();

        return new JsonResponse(
            ['message' => 'Book deleted successfully'],
            Response::HTTP_OK
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ADD REVIEW
    |--------------------------------------------------------------------------
    */
    #[Route('/{id}/reviews', methods: ['POST'])]
    public function addReview(
        int $id,
        Request $request,
        BookRepository $bookRepository,
        EntityManagerInterface $em
    ): JsonResponse {
        $book = $bookRepository->find($id);

        if (!$book) {
            return new JsonResponse(
                ['message' => 'Book not found'],
                Response::HTTP_NOT_FOUND
            );
        }

        $data = json_decode($request->getContent(), true);

        if (!isset($data['rating'], $data['comment'])) {
            return new JsonResponse(
                ['message' => 'Missing required fields'],
                Response::HTTP_BAD_REQUEST
            );
        }

        $review = (new Review())
            ->setRating((int) $data['rating'])
            ->setComment(trim($data['comment']))
            ->setBook($book);

        $em->persist($review);
        $em->flush();

        return new JsonResponse([
            'id' => $review->getId(),
            'rating' => $review->getRating(),
            'comment' => $review->getComment(),
            'createdAt' => $review->getCreatedAt()?->format('Y-m-d H:i:s'),
            'bookId' => $book->getId(),
        ], Response::HTTP_CREATED);
    }

    /*
    |--------------------------------------------------------------------------
    | GET REVIEWS FOR BOOK
    |--------------------------------------------------------------------------
    */
    #[Route('/{id}/reviews', methods: ['GET'])]
    public function reviews(int $id, BookRepository $bookRepository): JsonResponse
    {
        $book = $bookRepository->find($id);

        if (!$book) {
            return new JsonResponse(
                ['message' => 'Book not found'],
                Response::HTTP_NOT_FOUND
            );
        }

        $data = [];

        foreach ($book->getReviews() as $review) {
            $data[] = [
                'id' => $review->getId(),
                'rating' => $review->getRating(),
                'comment' => $review->getComment(),
                'createdAt' => $review->getCreatedAt()?->format('Y-m-d H:i:s'),
            ];
        }

        return new JsonResponse($data, Response::HTTP_OK);
    }
}