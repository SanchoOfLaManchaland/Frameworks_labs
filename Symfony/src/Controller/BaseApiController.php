<?php

namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

abstract class BaseApiController extends AbstractController
{
    public function __construct(protected EntityManagerInterface $em)
    {
    }

    protected function body(Request $request): array
    {
        $data = json_decode($request->getContent(), true);

        return is_array($data) ? $data : [];
    }

    protected function missing(array $data, array $required): ?JsonResponse
    {
        $missing = array_values(array_filter(
            $required,
            fn (string $f) => !isset($data[$f]) || $data[$f] === ''
        ));

        return $missing
            ? $this->json(['error' => 'Missing fields: ' . implode(', ', $missing)], 422)
            : null;
    }

    protected function notFound(string $what, int|string $id): JsonResponse
    {
        return $this->json(['error' => $what . ' ' . $id . ' not found'], 404);
    }

    protected function fillEntity(object $entity, array $data): ?JsonResponse
    {
        try {
            $entity->fill($data);
        } catch (\Throwable $e) {
            return $this->json(['error' => 'Invalid data: ' . $e->getMessage()], 422);
        }

        return null;
    }

    protected function saveEntity(object $entity): ?JsonResponse
    {
        try {
            $this->em->persist($entity);
            $this->em->flush();
        } catch (\Throwable $e) {
            return $this->json(['error' => 'Database error: ' . $e->getMessage()], 409);
        }

        return null;
    }

    protected function removeEntity(object $entity): ?JsonResponse
    {
        try {
            $this->em->remove($entity);
            $this->em->flush();
        } catch (\Throwable $e) {
            return $this->json(['error' => 'Cannot delete: ' . $e->getMessage()], 409);
        }

        return null;
    }
}
