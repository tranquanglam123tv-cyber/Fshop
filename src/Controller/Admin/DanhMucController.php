<?php

namespace App\Controller\Admin;

use App\Entity\DanhMuc;
use App\Repository\DanhMucRepository;
use App\Form\DanhMucType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/danh-muc')]
#[IsGranted('ROLE_ADMIN')]
class DanhMucController extends AbstractController
{
    #[Route('/', name: 'app_admin_danh_muc_index', methods: ['GET'])]
    public function index(DanhMucRepository $repo): Response
    {
        return $this->render('admin/danh_muc/index.html.twig', [
            'danh_mucs' => $repo->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_admin_danh_muc_new', methods: ['GET','POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $danhMuc = new DanhMuc();
        $form = $this->createForm(DanhMucType::class, $danhMuc);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($danhMuc);
            $em->flush();

            $this->addFlash('success', 'Thêm danh mục thành công!');
            return $this->redirectToRoute('app_admin_danh_muc_index');
        }

        return $this->render('admin/danh_muc/form.html.twig', [
            'form' => $form->createView(),
            'title' => 'Thêm danh mục'
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_danh_muc_edit', methods: ['GET','POST'])]
    public function edit(Request $request, DanhMuc $danhMuc, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(DanhMucType::class, $danhMuc);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Cập nhật danh mục thành công!');
            return $this->redirectToRoute('app_admin_danh_muc_index');
        }

        return $this->render('admin/danh_muc/form.html.twig', [
            'form' => $form->createView(),
            'title' => 'Sửa danh mục'
        ]);
    }

    #[Route('/{id}', name: 'app_admin_danh_muc_delete', methods: ['POST'])]
    public function delete(Request $request, DanhMuc $danhMuc, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$danhMuc->getId(), $request->request->get('_token'))) {

            // ❌ Không cho xoá nếu còn sản phẩm
            if ($danhMuc->getSanPhams()->count() > 0) {
                $this->addFlash('error', 'Không thể xoá vì danh mục vẫn còn sản phẩm!');
                return $this->redirectToRoute('app_admin_danh_muc_index');
            }

            $em->remove($danhMuc);
            $em->flush();

            $this->addFlash('success', 'Đã xoá danh mục!');
        }

        return $this->redirectToRoute('app_admin_danh_muc_index');
    }
}