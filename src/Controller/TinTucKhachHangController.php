<?php

namespace App\Controller;

use App\Entity\TinTuc;
use App\Repository\TinTucRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TinTucKhachHangController extends AbstractController
{
    #[Route('/tin-tuc', name: 'app_khach_hang_tin_tuc')]
    public function index(TinTucRepository $tinTucRepository): Response
    {
        // Lấy tất cả tin tức, sắp xếp mới nhất lên đầu
        $newsFromDb = $tinTucRepository->findBy([], ['ngayDang' => 'DESC']);
        
        $featured = null;
        $remainingNews = [];

        if (!empty($newsFromDb)) {
            // Bài đầu tiên là bài nổi bật
            $featured = $newsFromDb[0];
            // Các bài từ vị trí thứ 2 trở đi là danh sách bên dưới
            $remainingNews = array_slice($newsFromDb, 1);
        }

        return $this->render('khachhang/tintucKH/index.html.twig', [
            'featured' => $featured,
            'all_news' => $remainingNews,
        ]);
    }

    #[Route('/tin-tuc/{id}', name: 'app_khach_hang_tin_tuc_detail')]
    public function detail(TinTuc $tinTuc): Response
    {
        return $this->render('khachhang/tintucKH/detail.html.twig', [
            'tin' => $tinTuc,
        ]);
    }
}