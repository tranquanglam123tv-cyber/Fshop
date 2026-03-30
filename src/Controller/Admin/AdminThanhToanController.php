<?php

namespace App\Controller\Admin;

use App\Entity\ThanhToan;
use App\Repository\ThanhToanRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/thanh-toan')]
class AdminThanhToanController extends AbstractController
{
    // Hiển thị danh sách lịch sử thanh toán
    #[Route('/', name: 'app_admin_thanh_toan_index')]
    public function index(ThanhToanRepository $thanhToanRepo): Response
    {
        return $this->render('admin/thanh_toan/index.html.twig', [
            'thanhToans' => $thanhToanRepo->findBy([], ['ngayThanhToan' => 'DESC']),
        ]);
    }

    // Xác nhận đã nhận tiền thành công
    #[Route('/xac-nhan/{id}', name: 'app_admin_thanh_toan_confirm', methods: ['POST'])]
    public function confirm(ThanhToan $thanhToan, EntityManagerInterface $em): Response
    {
        // 1. Cập nhật trạng thái Thanh toán
        $thanhToan->setTrangThaiThanhToan('Thành công');
        
        // 2. Cập nhật trạng thái Đơn hàng tương ứng (Logic liên kết Entity của bạn)
        $donHang = $thanhToan->getDonHang();
        if ($donHang) {
            $donHang->setTrangThai('Đã thanh toán'); // Cập nhật trạng thái mới cho DonHang
        }

        $em->flush();

        $this->addFlash('success', 'Đã xác nhận thanh toán cho đơn hàng #' . ($donHang ? $donHang->getId() : 'N/A'));

        return $this->redirectToRoute('app_admin_thanh_toan_index');
    }
}