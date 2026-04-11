<?php

namespace App\Repository;

use App\Entity\MaGiamGia;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class MaGiamGiaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MaGiamGia::class);
    }

    public function findValidCode(string $code): ?MaGiamGia
    {
        $now = new \DateTime(); // Sử dụng DateTime thông thường

        return $this->createQueryBuilder('m')
            ->where('m.code = :code')
            ->andWhere('m.trangThai = :status')
            ->andWhere('m.ngayBatDau <= :now')
            ->andWhere('m.ngayKetThuc >= :now')
            ->setParameter('code', trim($code))
            ->setParameter('status', 'Hoạt động')
            ->setParameter('now', $now)
            ->getQuery()
            ->getOneOrNullResult();
    }
}