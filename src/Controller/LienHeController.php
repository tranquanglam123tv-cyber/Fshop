<?php

namespace App\Controller; 

use App\Repository\ContactConfigRepository; // Phải có dòng này để gọi Repository
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class LienHeController extends AbstractController
{
    #[Route('/lien-he', name: 'app_khachhang_lienhe')]
    public function index(ContactConfigRepository $repo): Response
    {
        // Lấy bản ghi thông tin liên hệ duy nhất trong SQL
        // Nếu sếp chưa nhập gì trong Admin, nó sẽ trả về null
        $config = $repo->findOneBy([]); 

        return $this->render('khachhang/lienhe/index.html.twig', [
            'config' => $config
        ]);
    }
}