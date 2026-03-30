<?php

namespace App\Repository;

use App\Entity\MaGiamGia;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<MaGiamGia>
 */
class MaGiamGiaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MaGiamGia::class);
    }
    
    public function findValidCode(string $code): ?MaGiamGia
{
    $now = new \DateTimeImmutable();
    return $this->createQueryBuilder('m')
        ->where('m.code = :code')
        ->andWhere('m.trangThai = :status')
        ->andWhere('m.ngayBatDau <= :now')
        ->andWhere('m.ngayKetThuc >= :now')
        ->setParameter('code', $code)
        ->setParameter('status', 'Hoạt động')
        ->setParameter('now', $now)
        ->getQuery()
        ->getOneOrNullResult();
}

    //    /**
    //     * @return MaGiamGia[] Returns an array of MaGiamGia objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('m')
    //            ->andWhere('m.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('m.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?MaGiamGia
    //    {
    //        return $this->createQueryBuilder('m')
    //            ->andWhere('m.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
