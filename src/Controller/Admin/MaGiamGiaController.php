<?php

namespace App\Controller\Admin;

use App\Entity\MaGiamGia;
use App\Form\MaGiamGiaType;
use App\Repository\MaGiamGiaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/ma-giam-gia', name: 'app_admin_ma_giam_gia_')]
final class MaGiamGiaController extends AbstractController
{
    #[Route('/', name: 'index', methods: ['GET'])]
    public function index(MaGiamGiaRepository $repository): Response
    {
        return $this->render('admin/ma_giam_gia/index.html.twig', [
            'ma_giam_gias' => $repository->findAll(),
        ]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $maGiamGia = new MaGiamGia();
        $form = $this->createForm(MaGiamGiaType::class, $maGiamGia);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($maGiamGia);
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_ma_giam_gia_index');
        }

        return $this->render('admin/ma_giam_gia/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(MaGiamGia $maGiamGia): Response
    {
        return $this->render('admin/ma_giam_gia/show.html.twig', [
            'ma_giam_gia' => $maGiamGia,
        ]);
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, MaGiamGia $maGiamGia, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(MaGiamGiaType::class, $maGiamGia);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            return $this->redirectToRoute('app_admin_ma_giam_gia_index');
        }

        return $this->render('admin/ma_giam_gia/edit.html.twig', [
            'form' => $form->createView(),
            'ma_giam_gia' => $maGiamGia,
        ]);
    }

    #[Route('/{id}', name: 'delete', methods: ['POST'])]
    public function delete(Request $request, MaGiamGia $maGiamGia, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$maGiamGia->getId(), $request->request->get('_token'))) {
            $entityManager->remove($maGiamGia);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_admin_ma_giam_gia_index');
    }
}