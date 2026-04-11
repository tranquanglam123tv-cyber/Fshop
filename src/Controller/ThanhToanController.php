<?php

namespace App\Controller;

use App\Entity\DonHang;
use App\Entity\ThanhToan;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ThanhToanController extends AbstractController
{
    /**
     * Bước 1: Hiển thị mã QR VietQR cho khách hàng quét
     */
    #[Route('/thanh-toan/qr/{id}', name: 'app_payment_qr')]
    public function showQr(DonHang $donHang): Response
    {
        // THÔNG TIN NGÂN HÀNG CỦA BẠN (Cần sửa lại cho đúng)
        $bankBin = "970436"; // Ví dụ: 970422 là mã MB Bank, 970436 là Vietcombank
        $bankAcc = "1024916501"; // Số tài khoản ngân hàng của bạn
        $accountName = "TRAN QUANG LAM"; // Tên chủ tài khoản (không dấu)
        
        $amount = $donHang->getTongTien();
        $memo = "FSHOP" . $donHang->getId(); // Nội dung chuyển khoản: FSHOP + mã đơn

        // Tạo link VietQR chuẩn (Sử dụng API miễn phí của vietqr.io)
        $qrUrl = "https://img.vietqr.io/image/{$bankBin}-{$bankAcc}-compact.png?amount={$amount}&addInfo={$memo}&accountName=" . urlencode($accountName);

        return $this->render('khachhang/thanh_toan/qr_manual.html.twig', [
            'qrUrl' => $qrUrl,
            'donHang' => $donHang,
            'memo' => $memo
        ]);
    }

    /**
     * Bước 2: Xử lý khi khách bấm nút "Tôi đã chuyển khoản"
     */
    #[Route('/thanh-toan/xac-nhan-thu-cong/{id}', name: 'app_thanh_toan_confirm_manual')]
    public function confirmManual(DonHang $donHang, EntityManagerInterface $em): Response
    {
        // 1. Cập nhật trạng thái đơn hàng sang chờ xác nhận
        $donHang->setTrangThai('ChoXacNhanThanhToan'); 
        
        // 2. Tạo bản ghi vào bảng ThanhToan để lưu vết
        $thanhToan = new ThanhToan();
        $thanhToan->setDonHang($donHang);
        $thanhToan->setPhuongThuc('VietQR');
        $thanhToan->setTrangThaiThanhToan('ChoKiemTra');
        $thanhToan->setNgayThanhToan(new \DateTimeImmutable());
        
        $em->persist($thanhToan);
        $em->flush();

        // 3. Thông báo và chuyển hướng về trang thành công
        $this->addFlash('success', 'Hệ thống đã ghi nhận. Shop sẽ kiểm tra tài khoản và giao hàng ngay cho bạn!');
        return $this->redirectToRoute('app_thanh_toan_success', ['id' => $donHang->getId()]);
    }

    /**
     * Bước 3: Trang thông báo hoàn tất đặt hàng
     */
    #[Route('/thanh-toan/thanh-cong/{id}', name: 'app_thanh_toan_success')]
    public function success(DonHang $donHang): Response
    {
        return $this->render('khachhang/thanh_toan/success.html.twig', [
            'donHang' => $donHang
        ]);
    }
}