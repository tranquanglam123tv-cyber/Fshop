<?php

namespace App\Controller;

use App\Repository\SanPhamRepository;
use App\Repository\DanhMucRepository;
use App\Repository\TinTucRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(SanPhamRepository $spRepo, DanhMucRepository $dmRepo, TinTucRepository $ttRepo): Response
    {
        // Lấy 8 sản phẩm mới nhất
        $newProducts = $spRepo->findBy([], ['id' => 'DESC'], 8);
        
        // Lấy tất cả danh mục
        $categories = $dmRepo->findAll();
        
        // Lấy 2 tin tức mới nhất từ bảng TinTuc (SQL)
        $tinTucs = $ttRepo->findBy([], ['ngayDang' => 'DESC'], 2);

        return $this->render('home/index.html.twig', [
            'new_products' => $newProducts,
            'categories' => $categories,
            'all_news' => $tinTucs, // Truyền biến này sang file Twig ở trên
        ]);
    }
}