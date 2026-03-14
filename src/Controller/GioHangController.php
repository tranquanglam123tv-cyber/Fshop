<?php

namespace App\Controller;

use App\Entity\GioHang;
use App\Entity\ChiTietGioHang;
use App\Entity\DonHang;
use App\Entity\ChiTietDonHang;
use App\Entity\ThanhToan;
use App\Repository\SanPhamRepository;
use App\Repository\GioHangRepository;
use App\Repository\DonHangRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class GioHangController extends AbstractController
{
    #[Route('/khachhang/gio-hang', name: 'gio_hang')]
    public function index(GioHangRepository $gioHangRepo): Response
    {
        $user = $this->getUser();
        $gioHang = $gioHangRepo->findOneBy(['user' => $user]);

        return $this->render('khachhang/gio_hang/index.html.twig', [
            'gioHang' => $gioHang
        ]);
    }

    #[Route('/gio-hang/them/{id}', name: 'gio_hang_them')]
    public function them(
        $id,
        SanPhamRepository $sanPhamRepo,
        GioHangRepository $gioHangRepo,
        EntityManagerInterface $em
    ): Response {

        $user = $this->getUser();
        $sanPham = $sanPhamRepo->find($id);

        if (!$sanPham || $sanPham->getSoLuong() <= 0) {
            $this->addFlash('error', 'Sản phẩm đã hết hàng');
            return $this->redirectToRoute('gio_hang');
        }

        $gioHang = $gioHangRepo->findOneBy(['user' => $user]);

        if (!$gioHang) {
            $gioHang = new GioHang();
            $gioHang->setUser($user);
            $em->persist($gioHang);
        }

        foreach ($gioHang->getChiTietGioHangs() as $ct) {
            if ($ct->getSanPham() === $sanPham) {

                if ($ct->getSoLuong() + 1 > $sanPham->getSoLuong()) {
                    $this->addFlash('error', 'Vượt quá tồn kho');
                    return $this->redirectToRoute('gio_hang');
                }

                $ct->setSoLuong($ct->getSoLuong() + 1);
                $em->flush();
                return $this->redirectToRoute('gio_hang');
            }
        }

        $chiTiet = new ChiTietGioHang();
        $chiTiet->setGioHang($gioHang);
        $chiTiet->setSanPham($sanPham);
        $chiTiet->setSoLuong(1);

        $em->persist($chiTiet);
        $em->flush();

        return $this->redirectToRoute('gio_hang');
    }

    #[Route('/gio-hang/cap-nhat/{id}', name: 'gio_hang_cap_nhat', methods: ['POST'])]
    public function capNhat(
        $id,
        Request $request,
        EntityManagerInterface $em
    ): Response {

        $chiTiet = $em->getRepository(ChiTietGioHang::class)->find($id);
        $soLuongMoi = (int)$request->request->get('soLuong');

        if ($chiTiet && $soLuongMoi > 0) {

            $tonKho = $chiTiet->getSanPham()->getSoLuong();

            if ($soLuongMoi > $tonKho) {
                $this->addFlash('error', 'Số lượng vượt quá tồn kho');
            } else {
                $chiTiet->setSoLuong($soLuongMoi);
                $em->flush();
            }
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
        }

        return $this->redirectToRoute('gio_hang');
    }

    #[Route('/gio-hang/checkout', name: 'gio_hang_checkout')]
    public function checkout(
        GioHangRepository $gioHangRepo,
        EntityManagerInterface $em
    ): Response {

        $user = $this->getUser();
        $gioHang = $gioHangRepo->findOneBy(['user' => $user]);

        if (!$gioHang || $gioHang->getChiTietGioHangs()->isEmpty()) {
            return $this->redirectToRoute('gio_hang');
        }

        $donHang = new DonHang();
        $donHang->setUser($user);
        $donHang->setNgayDat(new \DateTime());
        $donHang->setTrangThai('Chờ xác nhận');

        $tongTien = 0;

        foreach ($gioHang->getChiTietGioHangs() as $ct) {

            $sanPham = $ct->getSanPham();

            if ($ct->getSoLuong() > $sanPham->getSoLuong()) {
                $this->addFlash('error', 'Sản phẩm không đủ tồn kho');
                return $this->redirectToRoute('gio_hang');
            }

            // 🔥 Trừ tồn kho
            $sanPham->setSoLuong(
                $sanPham->getSoLuong() - $ct->getSoLuong()
            );

            $chiTietDon = new ChiTietDonHang();
            $chiTietDon->setDonHang($donHang);
            $chiTietDon->setSanPham($sanPham);
            $chiTietDon->setSoLuong($ct->getSoLuong());
            $chiTietDon->setGia($sanPham->getGia());

            $tongTien += $ct->getSoLuong() * $sanPham->getGia();

            $em->persist($chiTietDon);
        }

        $donHang->setTongTien($tongTien);
        $em->persist($donHang);

        $thanhToan = new ThanhToan();
        $thanhToan->setDonHang($donHang);
        $thanhToan->setPhuongThuc('COD');
        $thanhToan->setTrangThai('Chưa thanh toán');
        $em->persist($thanhToan);

        foreach ($gioHang->getChiTietGioHangs() as $ct) {
            $em->remove($ct);
        }

        $em->flush();

        $this->addFlash('success', 'Đặt hàng thành công!');
        return $this->redirectToRoute('don_hang_cua_toi');
    }

    #[Route('/khachhang/don-hang', name: 'don_hang_cua_toi')]
    public function donHangCuaToi(DonHangRepository $repo): Response
    {
        $user = $this->getUser();
        $donHangs = $repo->findBy(
            ['user' => $user],
            ['ngayDat' => 'DESC']
        );

        return $this->render('khachhang/don_hang/index.html.twig', [
            'donHangs' => $donHangs
        ]);
    }
}