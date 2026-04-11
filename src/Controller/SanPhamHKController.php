<?php

namespace App\Controller;

use App\Entity\SanPham;
use App\Repository\SanPhamRepository;
use App\Repository\DanhMucRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request; // Quan trọng: Thêm dòng này để nhận dữ liệu từ Form
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SanPhamHKController extends AbstractController
{
    // Trang danh sách toàn bộ sản phẩm cho khách hàng có BỘ LỌC
    #[Route('/cua-hang', name: 'app_khachhang_sanpham_index')]
    public function index(
        Request $request, // Inject Request để lấy các tham số từ URL (?keyword=...&xuat_xu=...)
        SanPhamRepository $sanPhamRepository, 
        DanhMucRepository $danhMucRepository
    ): Response {
        // 1. Lấy dữ liệu từ URL (các ô input lọc)
        $keyword = $request->query->get('keyword');
        $xuatXu = $request->query->get('xuat_xu');
        $priceRange = $request->query->get('priceRange');
        $sort = $request->query->get('sort');

        // 2. Gọi hàm filterProducts thần thánh sếp vừa sửa trong Repository
        // Tham số thứ 2 (DanhMucId) truyền là NULL vì sếp muốn lọc danh mục theo nút bấm riêng
        $dsSanPham = $sanPhamRepository->filterProducts(
            $keyword,
            null, 
            $xuatXu,
            $priceRange,
            $sort
        );

        return $this->render('khachhang/sanphamHK/index.html.twig', [
            'san_phams'  => $dsSanPham, // Trả về danh sách đã được lọc
            'categories' => $danhMucRepository->findAll(),
        ]);
    }

    // Trang chi tiết 1 sản phẩm cụ thể
    #[Route('/cua-hang/{id}', name: 'app_khachhang_sanpham_show', requirements: ['id' => '\d+'])]
    public function show(SanPham $sanPham): Response
    {
        return $this->render('khachhang/sanphamHK/showSPkh.html.twig', [
            'san_pham' => $sanPham,
        ]);
    }
}