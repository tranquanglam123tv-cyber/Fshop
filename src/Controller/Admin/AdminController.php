<?php

namespace App\Controller\Admin;

use App\Repository\DonHangRepository;
use App\Repository\SanPhamRepository;
use App\Repository\DanhMucRepository;
use App\Repository\NguoiDungRepository;
use App\Repository\MaGiamGiaRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin')]
class AdminController extends AbstractController
{
    #[Route('/', name: 'app_admin_dashboard')]
    public function index(
        DonHangRepository $donHangRepo, 
        SanPhamRepository $sanPhamRepo,
        DanhMucRepository $danhMucRepo,
        NguoiDungRepository $nguoiDungRepo,
        MaGiamGiaRepository $maGiamGiaRepo
    ): Response {

        /* ===============================
           1. BIỂU ĐỒ DOANH THU 7 NGÀY
        =============================== */
        $stats = $donHangRepo->getDoanhThu7NgayGầnNhat();
        $labels = [];
        $data = [];

        foreach ($stats as $stat) {
            $dateStr = $stat['ngay'] instanceof \DateTimeInterface 
                ? $stat['ngay']->format('d/m') 
                : date('d/m', strtotime($stat['ngay']));
            $labels[] = $dateStr;
            $data[] = (float)$stat['doanh_thu'];
        }

        /* ===============================
           2. TOP 5 SẢN PHẨM BÁN CHẠY
        =============================== */
        $topSellers = $sanPhamRepo->getTopSellers(5);
        $pieLabels = [];
        $pieData = [];

        foreach ($topSellers as $item) {
            $pieLabels[] = $item['ten_sp'];
            $pieData[] = (int)$item['tong_ban'];
        }

        /* ===============================
           3. ĐƠN HÀNG MỚI NHẤT
        =============================== */
        $recentOrders = $donHangRepo->getDonHangMoiNhat(5);

        /* ===============================
           4. THỐNG KÊ SẢN PHẨM
        =============================== */
        $totalProducts = $sanPhamRepo->count([]);
        $lowStock = $sanPhamRepo->createQueryBuilder('sp')
            ->select('COUNT(sp.id)')
            ->where('sp.soLuong <= 10')
            ->andWhere('sp.soLuong > 0')
            ->getQuery()
            ->getSingleScalarResult();

        $outStock = $sanPhamRepo->createQueryBuilder('sp')
            ->select('COUNT(sp.id)')
            ->where('sp.soLuong = 0')
            ->getQuery()
            ->getSingleScalarResult();

        /* ===============================
           5. VOUCHER SẮP HẾT HẠN (Sửa logic lấy dữ liệu)
        =============================== */
        $today = new \DateTimeImmutable('today midnight');
        $sevenDaysFromNow = $today->modify('+7 days')->setTime(23, 59, 59);

        $expiringVouchers = $maGiamGiaRepo->createQueryBuilder('m')
            ->where('m.ngayKetThuc >= :now')
            ->andWhere('m.ngayKetThuc <= :limit')
            ->andWhere('m.trangThai = :status')
            ->setParameter('now', $today)
            ->setParameter('limit', $sevenDaysFromNow)
            ->setParameter('status', 'Hoạt động')
            ->orderBy('m.ngayKetThuc', 'ASC')
            ->setMaxResults(5)
            ->getQuery()
            ->getResult();

        /* ===============================
           6. THỐNG KÊ KHÁC
        =============================== */
        $totalCategories = $danhMucRepo->count([]);
        $totalOrders = $donHangRepo->count([]);
        $totalUsers = $nguoiDungRepo->count([]);

        return $this->render('admin/dashboard.html.twig', [
            'chartLabels' => json_encode($labels),
            'chartData' => json_encode($data),
            'pieLabels' => json_encode($pieLabels),
            'pieData' => json_encode($pieData),
            'recentOrders' => $recentOrders,
            'totalProducts' => $totalProducts,
            'lowStock' => $lowStock,
            'outStock' => $outStock,
            'totalCategories' => $totalCategories,
            'totalOrders' => $totalOrders,
            'totalUsers' => $totalUsers,
            'expiringVouchers' => $expiringVouchers
        ]);
    }
}