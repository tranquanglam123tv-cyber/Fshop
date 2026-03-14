<?php

namespace App\Controller\Admin;

use App\Entity\DonHang;
use App\Form\DonHangType;
use App\Repository\DonHangRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse; // Cần thiết cho AJAX
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/don-hang', name: 'app_admin_don_hang_')]
final class DonHangController extends AbstractController
{
    #[Route('/', name: 'index', methods: ['GET'])]
    public function index(DonHangRepository $donHangRepository): Response
    {
        return $this->render('admin/don_hang/index.html.twig', [
            'don_hangs' => $donHangRepository->findBy([], ['ngayDat' => 'DESC']), // Sắp xếp đơn mới nhất lên đầu
        ]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $donHang = new DonHang();
        $form = $this->createForm(DonHangType::class, $donHang);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($donHang);
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_don_hang_index');
        }

        return $this->render('admin/don_hang/new.html.twig', [
            'don_hang' => $donHang,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(DonHang $donHang): Response
    {
        return $this->render('admin/don_hang/show.html.twig', [
            'don_hang' => $donHang,
        ]);
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, DonHang $donHang, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(DonHangType::class, $donHang);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            return $this->redirectToRoute('app_admin_don_hang_index');
        }

        return $this->render('admin/don_hang/edit.html.twig', [
            'don_hang' => $donHang,
            'form' => $form->createView(),
        ]);
    }

    /**
     * Hàm cập nhật trạng thái nhanh qua AJAX
     */
    #[Route('/{id}/update-status', name: 'update_status', methods: ['POST'])]
    public function updateStatus(
        Request $request, 
        DonHang $donHang, 
        EntityManagerInterface $entityManager
    ): JsonResponse {
        // Lấy dữ liệu JSON từ fetch gửi lên
        $data = json_decode($request->getContent(), true);
        $newStatus = $data['status'] ?? null;

        // Các trạng thái hợp lệ
        $allowedStatuses = ['Chờ xác nhận', 'Chờ xử lý', 'Hoàn thành', 'Đã hủy'];

        if ($newStatus && in_array($newStatus, $allowedStatuses)) {
            $donHang->setTrangThai($newStatus);
            $entityManager->flush();

            return new JsonResponse(['success' => true]);
        }

        return new JsonResponse([
            'success' => false, 
            'message' => 'Trạng thái không hợp lệ'
        ], 400);
    }

    #[Route('/{id}', name: 'delete', methods: ['POST'])]
    public function delete(Request $request, DonHang $donHang, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$donHang->getId(), $request->request->get('_token'))) {
            $entityManager->remove($donHang);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_admin_don_hang_index');
    }
}