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

    protected function paginate(
        Request $request,
        string $entityClass,
        array $like = [],
        array $exact = [],
        array $dates = [],
    ): JsonResponse {
        $qb = $this->em->createQueryBuilder()
            ->select('e')
            ->from($entityClass, 'e')
            ->orderBy('e.id', 'ASC');

        foreach ($like as $param => $field) {
            $value = $request->query->get($param);
            if ($value !== null && $value !== '') {
                $qb->andWhere('e.' . $field . ' LIKE :' . $param)
                    ->setParameter($param, '%' . $value . '%');
            }
        }

        foreach ($exact as $param => $field) {
            $value = $request->query->get($param);
            if ($value !== null && $value !== '') {
                $qb->andWhere('e.' . $field . ' = :' . $param)
                    ->setParameter($param, $value);
            }
        }

        foreach ($dates as $param => $field) {
            $value = $request->query->get($param);
            if ($value !== null && $value !== '') {
                try {
                    $start = (new \DateTimeImmutable($value))->setTime(0, 0);
                } catch (\Throwable) {
                    return $this->json(['error' => 'Invalid date in ' . $param], 422);
                }
                $qb->andWhere('e.' . $field . ' >= :' . $param . '_from AND e.' . $field . ' < :' . $param . '_to')
                    ->setParameter($param . '_from', $start->format('Y-m-d H:i:s'))
                    ->setParameter($param . '_to', $start->modify('+1 day')->format('Y-m-d H:i:s'));
            }
        }

        $page = max(1, (int) $request->query->get('page', 1));
        $perPage = max(1, min((int) $request->query->get('itemsPerPage', 10), 100));

        $qb->setFirstResult(($page - 1) * $perPage)->setMaxResults($perPage);
        $paginator = new \Doctrine\ORM\Tools\Pagination\Paginator($qb, false);
        $total = count($paginator);

        return $this->json([
            'data' => array_map(fn ($e) => $e->toArray(), iterator_to_array($paginator)),
            'meta' => [
                'page' => $page,
                'itemsPerPage' => $perPage,
                'total' => $total,
                'totalPages' => (int) max(1, ceil($total / $perPage)),
            ],
        ]);
    }}
