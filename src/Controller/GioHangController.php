<?php

namespace App\Controller;

use App\Entity\DonHang;
use App\Entity\ChiTietDonHang;
use App\Entity\ThanhToan;
use App\Entity\ChiTietGioHang;
use App\Entity\GioHang;
use App\Entity\SanPham;
use App\Repository\MaGiamGiaRepository;
use App\Repository\GioHangRepository;
use App\Repository\SanPhamRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Annotation\Route;

class GioHangController extends AbstractController
{
    #[Route('/khachhang/gio-hang', name: 'gio_hang')]
    public function index(): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $gioHang = $user->getGioHang();

        return $this->render('khachhang/gio_hang/index.html.twig', [
            'gioHang' => $gioHang
        ]);
    }

    #[Route('/gio-hang/them/{id}', name: 'gio_hang_them')]
    public function them($id, SanPhamRepository $spRepo, EntityManagerInterface $em, Request $request): Response 
    {
        $user = $this->getUser();
        
        if (!$user) {
            if ($request->isXmlHttpRequest()) {
                return $this->json(['status' => 'error', 'message' => 'Vui lòng đăng nhập!'], 401);
            }
            return $this->redirectToRoute('app_login');
        }

        $sanPham = $spRepo->find($id);
        if (!$sanPham) {
            return $this->json(['status' => 'error', 'message' => 'Sản phẩm không tồn tại!'], 404);
        }

        $qty = $request->query->getInt('qty', 1);
        if ($qty < 1) $qty = 1;

        $gioHang = $user->getGioHang();
        if (!$gioHang) {
            $gioHang = new GioHang();
            $gioHang->setNguoiDung($user);
            $gioHang->setNgayTao(new \DateTimeImmutable());
            $gioHang->setNgayCapNhat(new \DateTimeImmutable());
            $em->persist($gioHang);
        }

        $chiTiet = null;
        foreach ($gioHang->getChiTietGioHangs() as $ct) {
            if ($ct->getSanPham()->getId() === $sanPham->getId()) {
                $chiTiet = $ct;
                break;
            }
        }

        if ($chiTiet) {
            $chiTiet->setSoLuong($chiTiet->getSoLuong() + $qty);
            $chiTiet->setNgayCapNhat(new \DateTimeImmutable());
        } else {
            $chiTiet = new ChiTietGioHang();
            $chiTiet->setGioHang($gioHang);
            $chiTiet->setSanPham($sanPham);
            $chiTiet->setSoLuong($qty);
            $chiTiet->setNgayThem(new \DateTimeImmutable());
            $chiTiet->setNgayCapNhat(new \DateTimeImmutable());
            $em->persist($chiTiet);
        }

        $em->flush();

        $totalQuantity = 0;
        foreach ($gioHang->getChiTietGioHangs() as $item) {
            $totalQuantity += $item->getSoLuong();
        }

        if ($request->isXmlHttpRequest()) {
            return $this->json([
                'status' => 'success',
                'message' => 'Đã thêm ' . $qty . ' ' . $sanPham->getDonViTinh() . ' ' . $sanPham->getTenSP() . ' vào giỏ!',
                'totalItems' => $totalQuantity
            ]);
        }

        $this->addFlash('success', 'Đã thêm vào giỏ hàng!');
        return $this->redirectToRoute('gio_hang');
    }

    #[Route('/gio-hang/cap-nhat/{id}', name: 'gio_hang_cap_nhat', methods: ['POST'])]
    public function capNhat($id, Request $request, EntityManagerInterface $em): Response 
    {
        $chiTiet = $em->getRepository(ChiTietGioHang::class)->find($id);
        $soLuongMoi = (int)$request->request->get('soLuong');

        if ($chiTiet && $soLuongMoi > 0) {
            $chiTiet->setSoLuong($soLuongMoi);
            $em->flush();
        }
        
        return $this->redirectToRoute('gio_hang');
    }

    #[Route('/gio-hang/xoa/{id}', name: 'gio_hang_xoa')]
    public function xoa($id, EntityManagerInterface $em): Response 
    {
        $chiTiet = $em->getRepository(ChiTietGioHang::class)->find($id);
        if ($chiTiet) { 
            $em->remove($chiTiet); 
            $em->flush(); 
            $this->addFlash('info', 'Đã xóa sản phẩm khỏi giỏ hàng.');
        }
        return $this->redirectToRoute('gio_hang');
    }

    #[Route('/gio-hang/xoa-nhieu', name: 'gio_hang_xoa_nhieu')]
    public function xoaNhieu(Request $request, EntityManagerInterface $em): Response
    {
        $idsString = $request->query->get('ids');
        if ($idsString) {
            $ids = explode(',', $idsString);
            $repository = $em->getRepository(ChiTietGioHang::class);
            foreach ($ids as $id) {
                $item = $repository->find($id);
                if ($item) {
                    $em->remove($item);
                }
            }
            $em->flush();
            $this->addFlash('success', 'Đã xóa các sản phẩm được chọn!');
        }
        return $this->redirectToRoute('gio_hang');
    }

    #[Route('/gio-hang/checkout', name: 'gio_hang_checkout')]
    public function checkout(Request $request, EntityManagerInterface $em): Response 
    {
        $user = $this->getUser();
        $gioHang = $user ? $user->getGioHang() : null;

        if (!$gioHang || count($gioHang->getChiTietGioHangs()) === 0) {
            $this->addFlash('error', 'Giỏ hàng của bạn đang trống.');
            return $this->redirectToRoute('gio_hang');
        }

        $selectedIds = $request->query->get('items');
        $itemsToDisplay = $gioHang->getChiTietGioHangs();

        if ($selectedIds) {
            $ids = explode(',', $selectedIds);
            $filteredItems = [];
            foreach ($itemsToDisplay as $item) {
                if (in_array($item->getId(), $ids)) {
                    $filteredItems[] = $item;
                }
            }
            if (empty($filteredItems)) {
                $this->addFlash('error', 'Sản phẩm được chọn không hợp lệ.');
                return $this->redirectToRoute('gio_hang');
            }
            $itemsToDisplay = $filteredItems;
        }

        return $this->render('khachhang/gio_hang/checkout.html.twig', [
            'gioHang' => $gioHang,
            'itemsToDisplay' => $itemsToDisplay,
            'user' => $user
        ]);
    }

    #[Route('/gio-hang/process', name: 'gio_hang_process', methods: ['POST'])]
    public function process(Request $request, EntityManagerInterface $em, SessionInterface $session): Response 
    {
        $user = $this->getUser();
        
        // SỬA LỖI: Kiểm tra $user trước khi gọi getGioHang()
        if (!$user) {
            $this->addFlash('error', 'Vui lòng đăng nhập để thanh toán.');
            return $this->redirectToRoute('app_login');
        }

        $gioHang = $user->getGioHang();
        $diaChi = $request->request->get('dia_chi');
        $phuongThucTT = $request->request->get('phuong_thuc_tt');

        if (!$diaChi) {
            $this->addFlash('error', 'Vui lòng nhập địa chỉ giao hàng.');
            return $this->redirectToRoute('gio_hang_checkout');
        }

        if (!$gioHang || count($gioHang->getChiTietGioHangs()) === 0) {
            $this->addFlash('error', 'Giỏ hàng của bạn trống.');
            return $this->redirectToRoute('gio_hang');
        }

        $donHang = new DonHang();
        $donHang->setNguoiDung($user);
        $donHang->setNgayDat(new \DateTimeImmutable());
        $donHang->setTrangThai('Chờ xác nhận');
        $donHang->setDiaChiGiaoHang($diaChi);

        $tongTienHang = 0;
        foreach ($gioHang->getChiTietGioHangs() as $ct) {
            $chiTietDon = new ChiTietDonHang();
            $chiTietDon->setDonHang($donHang);
            $chiTietDon->setSanPham($ct->getSanPham());
            $chiTietDon->setSoLuong($ct->getSoLuong());
            $chiTietDon->setDonGia($ct->getSanPham()->getGiaSP());
            $chiTietDon->setThanhTien($ct->getSoLuong() * $ct->getSanPham()->getGiaSP());
            $chiTietDon->setNgayThem(new \DateTimeImmutable());
            $chiTietDon->setNgayCapNhat(new \DateTimeImmutable());
            
            $tongTienHang += $chiTietDon->getThanhTien();
            $em->persist($chiTietDon);
            $em->remove($ct); 
        }

        $coupon = $session->get('applied_coupon');
        if ($coupon) {
            $discount = ($coupon['type'] === 'percent') ? ($tongTienHang * $coupon['value'] / 100) : $coupon['value'];
            $tongTienHang -= $discount;
            $session->remove('applied_coupon');
        }

        $donHang->setTongTien(max(0, $tongTienHang));
        $em->persist($donHang);
        $em->flush(); 

        if ($phuongThucTT === 'vietqr') {
            return $this->redirectToRoute('app_payment_qr', ['id' => $donHang->getId()]);
        }

        $thanhToan = new ThanhToan();
        $thanhToan->setDonHang($donHang);
        $thanhToan->setPhuongThuc('COD');
        $thanhToan->setTrangThaiThanhToan('ChuaThanhToan');
        $thanhToan->setNgayThanhToan(new \DateTimeImmutable());
        $em->persist($thanhToan);
        $em->flush();

        $this->addFlash('success', 'Đặt hàng thành công! Vui lòng thanh toán khi nhận hàng.');
        return $this->redirectToRoute('app_thanh_toan_success', ['id' => $donHang->getId()]); 
    }

    #[Route('/gio-hang/ap-dung-ma', name: 'gio_hang_ap_dung_ma', methods: ['POST'])]
    public function apDungMa(Request $request, MaGiamGiaRepository $maRepo, SessionInterface $session): Response 
    {
        $code = $request->request->get('coupon_code');
        $ma = $maRepo->findOneBy(['code' => $code, 'trangThai' => 'Đang áp dụng']);

        if (!$ma) {
            $this->addFlash('error', 'Mã giảm giá không tồn tại hoặc đã hết hạn!');
            $session->remove('applied_coupon');
            return $this->redirectToRoute('gio_hang');
        }

        $now = new \DateTimeImmutable();
        if ($now < $ma->getNgayBatDau() || $now > $ma->getNgayKetThuc()) {
            $this->addFlash('error', 'Mã giảm giá này hiện không trong thời gian sử dụng!');
            $session->remove('applied_coupon');
            return $this->redirectToRoute('gio_hang');
        }

        $session->set('applied_coupon', [
            'code'  => $ma->getCode(),
            'value' => (float)$ma->getGiaTri(),
            'type'  => $ma->getLoaiGiam()
        ]);

        $this->addFlash('success', 'Đã áp dụng mã giảm giá thành công!');
        return $this->redirectToRoute('gio_hang');
    }
}