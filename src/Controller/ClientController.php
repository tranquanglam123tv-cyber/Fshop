<?php

namespace App\Controller;

use App\Repository\SanPhamRepository;
use App\Repository\DanhMucRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;

class ClientController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(SanPhamRepository $spRepo, DanhMucRepository $dmRepo)
    {
        return $this->render('client/index.html.twig', [
            'categories' => $dmRepo->findAll(),
            'new_products' => $spRepo->findBy([], ['id' => 'DESC'], 4)
        ]);
    }

    #[Route('/products', name: 'app_products')]
    public function products(SanPhamRepository $spRepo, DanhMucRepository $dmRepo)
    {
        return $this->render('client/products.html.twig', [
            'products' => $spRepo->findAll(),
            'categories' => $dmRepo->findAll()
        ]);
    }
}