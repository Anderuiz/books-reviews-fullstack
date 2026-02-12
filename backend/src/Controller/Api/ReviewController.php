<?php

namespace App\Controller\Api;

use App\Entity\Review;
use App\Repository\ReviewRepository;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/reviews')]
class ReviewController extends AbstractController
{
    /*GET ALL REVIEWS*/
    #[Route('', methods: ['GET'])]
    public function index(ReviewRepository $reviewRepository): JsonResponse
    {
        $reviews = $reviewRepository->findAll();

        $data = [];

        foreach ($reviews as $review) {
            $data[] = [
                'id' => $review->getId(),
                'rating' => $review->getRating(),
                'comment' => $review->getComment(),
                'createdAt' => $review->getCreatedAt()?->format('Y-m-d H:i:s'),
                'bookId' => $review->getBook()?->getId(),
            ];
        }

        return $this->json($data, Response::HTTP_OK);
    }

    /*GET ONE REVIEW*/
    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id, ReviewRepository $reviewRepository): JsonResponse
    {
        $review = $reviewRepository->find($id);

        if (!$review) {
            return $this->json(
                ['message' => 'Review not found'],
                Response::HTTP_NOT_FOUND
            );
        }

        return $this->json([
            'id' => $review->getId(),
            'rating' => $review->getRating(),
            'comment' => $review->getComment(),
            'createdAt' => $review->getCreatedAt()?->format('Y-m-d H:i:s'),
            'bookId' => $review->getBook()?->getId(),
        ], Response::HTTP_OK);
    }

    /*CREATE REVIEW*/
    #[Route('', methods: ['POST'])]
    public function create(
        Request $request,
        BookRepository $bookRepository,
        EntityManagerInterface $em
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (
            !isset($data['book_id']) ||
            !isset($data['rating']) ||
            !isset($data['comment'])
        ) {
            return $this->json(
                ['message' => 'Missing required fields'],
                Response::HTTP_BAD_REQUEST
            );
        }

        $book = $bookRepository->find($data['book_id']);

        if (!$book) {
            return $this->json(
                ['message' => 'Book not found'],
                Response::HTTP_BAD_REQUEST
            );
        }

        if ($data['rating'] < 1 || $data['rating'] > 5) {
            return $this->json(
                ['message' => 'Rating must be between 1 and 5'],
                Response::HTTP_BAD_REQUEST
            );
        }

        if (trim($data['comment']) === '') {
            return $this->json(
                ['message' => 'Comment cannot be empty'],
                Response::HTTP_BAD_REQUEST
            );
        }

        $review = new Review();
        $review->setRating((int) $data['rating']);
        $review->setComment($data['comment']);
        $review->setBook($book);

        $em->persist($review);
        $em->flush();

        return $this->json([
            'id' => $review->getId(),
            'rating' => $review->getRating(),
            'comment' => $review->getComment(),
            'createdAt' => $review->getCreatedAt()?->format('Y-m-d H:i:s'),
            'bookId' => $book->getId()
        ], Response::HTTP_CREATED);
    }

    /*DELETE REVIEW*/
    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(
        int $id,
        ReviewRepository $reviewRepository,
        EntityManagerInterface $em
    ): JsonResponse {
        $review = $reviewRepository->find($id);

        if (!$review) {
            return $this->json(
                ['message' => 'Review not found'],
                Response::HTTP_NOT_FOUND
            );
        }

        $em->remove($review);
        $em->flush();

        return $this->json(
            ['message' => 'Review deleted successfully'],
            Response::HTTP_OK
        );
    }
}