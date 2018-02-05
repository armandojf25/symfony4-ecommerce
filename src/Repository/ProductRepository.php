<?php
namespace App\Repository;

use App\Entity\Product;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Bridge\Doctrine\RegistryInterface;

class ProductRepository extends ServiceEntityRepository
{
    public function __construct(RegistryInterface $registry)
    {
        parent::__construct($registry, Product::class);
    }

    public function findActive()
    {
        return $this->createQueryBuilder('p')
            ->where('p.active = true')
            ->andWhere('p.stock > 0')
            ->orderBy('p.createdAt', 'DESC')
            ->getQuery()->getResult();
    }

    public function findByCategory(int $categoryId)
    {
        return $this->createQueryBuilder('p')
            ->where('p.category = :cat')
            ->andWhere('p.active = true')
            ->setParameter('cat', $categoryId)
            ->orderBy('p.name', 'ASC')
            ->getQuery()->getResult();
    }

    public function search(string $term)
    {
        return $this->createQueryBuilder('p')
            ->where('p.name LIKE :term OR p.description LIKE :term')
            ->andWhere('p.active = true')
            ->setParameter('term', "%$term%")
            ->getQuery()->getResult();
    }
}
