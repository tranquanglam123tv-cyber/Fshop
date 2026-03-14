<?php

namespace App\Repository;

use App\Entity\SanPham;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class SanPhamRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SanPham::class);
    }

    public function getTopSellers(int $limit = 5): array
{
    $conn = $this->getEntityManager()->getConnection();
    $sql = "SELECT TOP $limit sp.ten_sp, SUM(ct.so_luong) as tong_ban 
            FROM san_pham sp 
            JOIN chi_tiet_don_hang ct ON sp.id = ct.san_pham_id 
            GROUP BY sp.ten_sp 
            ORDER BY tong_ban DESC";
    return $conn->executeQuery($sql)->fetchAllAssociative();
}

    public function filterProducts(
        ?string $keyword,
        ?int $danhMucId,
        ?string $xuatXu,
        ?string $priceRange,
        ?string $sort
    ) {
        $qb = $this->createQueryBuilder('sp')
            ->leftJoin('sp.danhMuc', 'dm')
            ->addSelect('dm');

        if ($keyword) {
            $qb->andWhere('sp.tenSP LIKE :kw OR sp.maSP LIKE :kw')
               ->setParameter('kw', '%' . $keyword . '%');
        }

        if ($danhMucId) {
            $qb->andWhere('dm.id = :dm')
               ->setParameter('dm', $danhMucId);
        }

        if ($xuatXu) {
            $qb->andWhere('sp.xuatXu = :xx')
               ->setParameter('xx', $xuatXu);
        }

        if ($priceRange) {
            if ($priceRange === 'low') {
                $qb->andWhere('sp.giaSP < 50000');
            } elseif ($priceRange === 'mid') {
                $qb->andWhere('sp.giaSP BETWEEN 50000 AND 150000');
            } elseif ($priceRange === 'high') {
                $qb->andWhere('sp.giaSP > 150000');
            }
        }

        // SORT
        if ($sort === 'price_asc') {
            $qb->orderBy('sp.giaSP', 'ASC');
        } elseif ($sort === 'price_desc') {
            $qb->orderBy('sp.giaSP', 'DESC');
        } else {
            $qb->orderBy('sp.ngayTao', 'DESC');
        }

        return $qb->getQuery()->getResult();
    }
}