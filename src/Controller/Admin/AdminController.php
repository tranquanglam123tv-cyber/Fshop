<?php

namespace App\Controller\Admin;

use App\Repository\DonHangRepository;
use App\Repository\SanPhamRepository;
use App\Repository\DanhMucRepository;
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
        DanhMucRepository $danhMucRepo
    ): Response {
        // --- 1. Xử lý Biểu đồ Doanh thu (Line Chart) ---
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

        // --- 2. Xử lý Biểu đồ Tròn (Pie Chart - Top 5 sản phẩm) ---
        $topSellers = $sanPhamRepo->getTopSellers(5);
        $pieLabels = [];
        $pieData = [];
        foreach ($topSellers as $item) {
            $pieLabels[] = $item['ten_sp'];
            $pieData[] = (int)$item['tong_ban'];
        }

        // --- 3. Lấy 5 đơn hàng mới nhất cho bảng ---
        $recentOrders = $donHangRepo->getDonHangMoiNhat(5);

        // --- 4. Trả dữ liệu ra View ---
        return $this->render('admin/dashboard.html.twig', [
            // Dữ liệu biểu đồ doanh thu
            'chartLabels' => json_encode($labels),
            'chartData' => json_encode($data),
            
            // Dữ liệu biểu đồ tròn
            'pieLabels' => json_encode($pieLabels),
            'pieData' => json_encode($pieData),
            
            // Danh sách đơn hàng
            'recentOrders' => $recentOrders,
            
            // Thống kê tổng quát (Stat-cards)
            'totalProducts' => $sanPhamRepo->count([]),
            'totalCategories' => $danhMucRepo->count([]),
            'totalOrders' => $donHangRepo->count([]),
        ]);
    }
}