<?php

namespace App\Controller\Admin;

use App\Entity\TinTuc;
use App\Form\TinTucType;
use App\Repository\TinTucRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/tin-tuc', name: 'app_admin_tin_tuc_')]
final class TinTucController extends AbstractController
{
    #[Route(name: 'app_admin_tin_tuc_index', methods: ['GET'])]
    public function index(TinTucRepository $tinTucRepository): Response
    {
        return $this->render('/admin/tin_tuc/index.html.twig', [
            'tin_tucs' => $tinTucRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_admin_tin_tuc_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $tinTuc = new TinTuc();
        $form = $this->createForm(TinTucType::class, $tinTuc);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($tinTuc);
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_tin_tuc_app_admin_tin_tuc_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('/admin/tin_tuc/new.html.twig', [
            'tin_tuc' => $tinTuc,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_tin_tuc_show', methods: ['GET'])]
    public function show(TinTuc $tinTuc): Response
    {
        return $this->render('/admin/tin_tuc/show.html.twig', [
            'tin_tuc' => $tinTuc,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_tin_tuc_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, TinTuc $tinTuc, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(TinTucType::class, $tinTuc);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_tin_tuc_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('/admin/tin_tuc/edit.html.twig', [
            'tin_tuc' => $tinTuc,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_tin_tuc_delete', methods: ['POST'])]
    public function delete(Request $request, TinTuc $tinTuc, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$tinTuc->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($tinTuc);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_tin_tuc_index', [], Response::HTTP_SEE_OTHER);
    }
}
