<?php

namespace App\Controller\Admin;

use App\Entity\TinTuc;
use App\Form\TinTucType;
use App\Repository\TinTucRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/admin/tin-tuc', name: 'app_admin_tin_tuc_')]
final class TinTucController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(TinTucRepository $tinTucRepository): Response
    {
        return $this->render('admin/tin_tuc/index.html.twig', [
            'tin_tucs' => $tinTucRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $tinTuc = new TinTuc();
        $form = $this->createForm(TinTucType::class, $tinTuc);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // XỬ LÝ UPLOAD FILE
            $imageFile = $form->get('hinhAnh')->getData();

            if ($imageFile) {
                $newFilename = $this->uploadImage($imageFile, $slugger);
                $tinTuc->setHinhAnh($newFilename);
            }

            $entityManager->persist($tinTuc);
            $entityManager->flush();

            $this->addFlash('success', 'Thêm tin tức mới thành công! 🌿');
            return $this->redirectToRoute('app_admin_tin_tuc_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/tin_tuc/new.html.twig', [
            'tin_tuc' => $tinTuc,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(TinTuc $tinTuc): Response
    {
        return $this->render('admin/tin_tuc/show.html.twig', [
            'tin_tuc' => $tinTuc,
        ]);
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, TinTuc $tinTuc, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $oldImage = $tinTuc->getHinhAnh(); // Lưu tên ảnh cũ
        $form = $this->createForm(TinTucType::class, $tinTuc);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('hinhAnh')->getData();

            if ($imageFile) {
                // Nếu có ảnh mới, upload và xóa ảnh cũ
                $newFilename = $this->uploadImage($imageFile, $slugger);
                $tinTuc->setHinhAnh($newFilename);
                
                // Xóa file cũ trong thư mục nếu tồn tại
                if ($oldImage) {
                    $this->removeOldFile($oldImage);
                }
            } else {
                // Nếu không chọn ảnh mới, giữ lại tên ảnh cũ
                $tinTuc->setHinhAnh($oldImage);
            }

            $entityManager->flush();
            $this->addFlash('success', 'Cập nhật tin tức thành công! ✨');
            return $this->redirectToRoute('app_admin_tin_tuc_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/tin_tuc/edit.html.twig', [
            'tin_tuc' => $tinTuc,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'delete', methods: ['POST'])]
    public function delete(Request $request, TinTuc $tinTuc, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$tinTuc->getId(), $request->getPayload()->getString('_token'))) {
            $image = $tinTuc->getHinhAnh();
            if ($image) {
                $this->removeOldFile($image);
            }
            $entityManager->remove($tinTuc);
            $entityManager->flush();
            $this->addFlash('success', 'Đã xóa bài viết! 🗑️');
        }

        return $this->redirectToRoute('app_admin_tin_tuc_index', [], Response::HTTP_SEE_OTHER);
    }

    // --- HÀM TRỢ GIÚP (HELPER METHODS) ---

    private function uploadImage($imageFile, SluggerInterface $slugger): string
    {
        $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
        $safeFilename = $slugger->slug($originalFilename);
        $newFilename = $safeFilename.'-'.uniqid().'.'.$imageFile->guessExtension();

        try {
            $imageFile->move(
                $this->getParameter('kernel.project_dir') . '/public/uploads',
                $newFilename
            );
        } catch (FileException $e) {
            // Xử lý lỗi nếu cần
        }

        return $newFilename;
    }

    private function removeOldFile(string $filename): void
    {
        $filePath = $this->getParameter('kernel.project_dir') . '/public/uploads/' . $filename;
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }
}