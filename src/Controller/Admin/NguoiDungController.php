<?php

namespace App\Controller\Admin;

use App\Entity\NguoiDung;
use App\Form\NguoiDungType;
use App\Repository\NguoiDungRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/nguoi-dung', name: 'app_admin_nguoi_dung_')]
class NguoiDungController extends AbstractController
{
    #[Route('/', name: 'index', methods: ['GET'])]
    public function index(NguoiDungRepository $nguoiDungRepository): Response
    {
        return $this->render('admin/nguoi_dung/index.html.twig', [
            'nguoi_dungs' => $nguoiDungRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $nguoiDung = new NguoiDung();
        $form = $this->createForm(NguoiDungType::class, $nguoiDung);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                // Lấy password từ form (trường không mapped)
                $plainPassword = $form->get('password')->getData();
                // Nếu không nhập pass thì mặc định là 123456
                $nguoiDung->setPassword($plainPassword ?: '123456');

                $entityManager->persist($nguoiDung);
                $entityManager->flush();

                $this->addFlash('success', 'Thêm mới người dùng thành công!');
                return $this->redirectToRoute('app_admin_nguoi_dung_index');
            } catch (\Exception $ex) {
                $this->addFlash('danger', 'Lỗi khi lưu dữ liệu: ' . $ex->getMessage());
            }
        }

        return $this->render('admin/nguoi_dung/new.html.twig', [
            'nguoi_dung' => $nguoiDung,
            'form' => $form->createView(),
        ]);
    }

    // --- HÀM SHOW NÀY LÀ HÀM BẠN ĐANG THIẾU ---
    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(NguoiDung $nguoiDung): Response
    {
        return $this->render('admin/nguoi_dung/show.html.twig', [
            'nguoi_dung' => $nguoiDung,
        ]);
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, NguoiDung $nguoiDung, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(NguoiDungType::class, $nguoiDung);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                // Nếu người dùng có nhập mật khẩu mới thì cập nhật
                $newPassword = $form->get('password')->getData();
                if (!empty($newPassword)) {
                    $nguoiDung->setPassword($newPassword);
                }

                $entityManager->flush();
                $this->addFlash('success', 'Cập nhật thông tin thành công!');
                return $this->redirectToRoute('app_admin_nguoi_dung_index');
            } catch (\Exception $ex) {
                $this->addFlash('danger', 'Lỗi khi cập nhật: ' . $ex->getMessage());
            }
        }

        return $this->render('admin/nguoi_dung/edit.html.twig', [
            'nguoi_dung' => $nguoiDung,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['POST'])]
    public function delete(Request $request, NguoiDung $nguoiDung, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$nguoiDung->getId(), $request->request->get('_token'))) {
            try {
                $entityManager->remove($nguoiDung);
                $entityManager->flush();
                $this->addFlash('success', 'Đã xóa người dùng thành công.');
            } catch (\Exception $ex) {
                $this->addFlash('danger', 'Không thể xóa người dùng này.');
            }
        }

        return $this->redirectToRoute('app_admin_nguoi_dung_index');
    }
}