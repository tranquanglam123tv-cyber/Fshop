<?php

namespace App\Repository;

use App\Entity\DonHang;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<DonHang>
 */
class DonHangRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, DonHang::class);
    }

    public function getDoanhThu7NgayGầnNhat(): array
{
    $conn = $this->getEntityManager()->getConnection();
    
    // Cú pháp dành riêng cho SQL Server (MSSQL)
    $sql = "
        SELECT 
            CAST(d.ngay_dat AS DATE) as ngay, 
            SUM(d.tong_tien) as doanh_thu
        FROM don_hang d
        WHERE d.ngay_dat >= DATEADD(day, -7, GETDATE())
        GROUP BY CAST(d.ngay_dat AS DATE)
        ORDER BY ngay ASC
    ";

    return $conn->executeQuery($sql)->fetchAllAssociative();
}

public function getDonHangMoiNhat(int $limit = 5): array
{
    return $this->createQueryBuilder('d')
        ->orderBy('d.ngayDat', 'DESC')
        ->setMaxResults($limit)
        ->getQuery()
        ->getResult();
}

    //    /**
    //     * @return DonHang[] Returns an array of DonHang objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('d')
    //            ->andWhere('d.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('d.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?DonHang
    //    {
    //        return $this->createQueryBuilder('d')
    //            ->andWhere('d.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
