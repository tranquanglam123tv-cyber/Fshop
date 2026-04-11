<?php

namespace App\Controller\Admin;

use App\Entity\SanPham;
use App\Form\SanPhamType;
use App\Entity\DanhMuc;
use App\Repository\SanPhamRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/san-pham')]
#[IsGranted('ROLE_ADMIN')]
class SanPhamController extends AbstractController
{
    #[Route('/', name: 'app_admin_san_pham_index')]
    public function index(
        Request $request,
        SanPhamRepository $sanPhamRepository,
        EntityManagerInterface $em
    ): Response {
        $keyword = $request->query->get('keyword') ?: null;
        $danhMucId = $request->query->get('danh_muc');
        $danhMucId = $danhMucId !== '' ? (int)$danhMucId : null;
        $xuatXu = $request->query->get('xuat_xu') ?: null;
        $price = $request->query->get('price') ?: null;
        $sort = $request->query->get('sort') ?: null;

        $sanPhams = $sanPhamRepository->filterProducts($keyword, $danhMucId, $xuatXu, $price, $sort);

        if ($request->isXmlHttpRequest()) {
            return $this->render('admin/san_pham/_table.html.twig', ['san_phams' => $sanPhams]);
        }

        return $this->render('admin/san_pham/index.html.twig', [
            'san_phams' => $sanPhams,
            'danh_mucs' => $em->getRepository(DanhMuc::class)->findAll(),
            'selected_danh_muc' => $danhMucId
        ]);
    }

    #[Route('/bulk-new', name: 'app_admin_san_pham_bulk_new', methods: ['GET'])]
    public function bulkNew(EntityManagerInterface $em): Response
    {
        return $this->render('admin/san_pham/bulk_new.html.twig', [
            'danh_mucs' => $em->getRepository(DanhMuc::class)->findAll(),
        ]);
    }

    #[Route('/save-bulk', name: 'app_admin_san_pham_save_bulk', methods: ['POST'])]
    public function saveBulk(Request $request, EntityManagerInterface $em): Response
    {
        $productsData = $request->request->all('products');
        if (empty($productsData)) {
            $this->addFlash('error', 'Không có dữ liệu!');
            return $this->redirectToRoute('app_admin_san_pham_bulk_new');
        }

        foreach ($productsData as $data) {
            if (empty($data['tenSP'])) continue;

            $sanPham = new SanPham();
            $sanPham->setMaSP(($data['maSP'] ?? '') ?: 'SP-' . uniqid());
            $sanPham->setTenSP($data['tenSP']);
            $sanPham->setGiaSP(($data['giaSP'] ?? 0) ?: 0);
            $sanPham->setDonViTinh(($data['donViTinh'] ?? 'Kg') ?: 'Kg');
            $sanPham->setSoLuong((int)($data['soLuong'] ?? 0));
            $sanPham->setXuatXu($data['xuatXu'] ?? 'Việt Nam');
            $sanPham->setGiongLoai($data['giongLoai'] ?? 'Nông sản sạch');
            $sanPham->setKhoiLuong($data['khoiLuong'] ?? '0kg');
            $sanPham->setBaoQuan($data['baoQuan'] ?? 'Nơi thoáng mát');
            $sanPham->setMoTa($data['moTa'] ?? 'Nhập hàng loạt');
            $sanPham->setHinhAnh('default.jpg');
            $sanPham->setHanSuDung(new \DateTime('+1 year'));
            $sanPham->setNgayTao(new \DateTime());
            $sanPham->setNgayCapNhat(new \DateTime());
            
            if (!empty($data['danhMuc'])) {
                $danhMuc = $em->getRepository(DanhMuc::class)->find($data['danhMuc']);
                if ($danhMuc) $sanPham->setDanhMuc($danhMuc);
            }

            $em->persist($sanPham);
        }
        $em->flush();
        $this->addFlash('success', 'Đã nhập thành công!');
        return $this->redirectToRoute('app_admin_san_pham_index');
    }

    #[Route('/{id}/quick-upload', name: 'app_admin_san_pham_quick_upload', methods: ['POST'])]
    public function quickUpload(Request $request, SanPham $sanPham, EntityManagerInterface $em): Response
    {
        $file = $request->files->get('hinhAnh');
        if ($file) {
            $newFilename = uniqid().'.'.$file->guessExtension();
            $file->move($this->getParameter('images_directory'), $newFilename);
            $sanPham->setHinhAnh($newFilename);
            $sanPham->setNgayCapNhat(new \DateTime());
            $em->flush();
            
            return $this->json([
                'success' => true, 
                'new_url' => '/uploads/' . $newFilename
            ]);
        }
        return $this->json(['success' => false], 400);
    }

    #[Route('/new', name: 'app_admin_san_pham_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $sanPham = new SanPham();
        $form = $this->createForm(SanPhamType::class, $sanPham);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile $imageFile */
            $imageFile = $form->get('hinhAnh')->getData();
            if ($imageFile) {
                $newFilename = uniqid().'.'.$imageFile->guessExtension();
                $imageFile->move($this->getParameter('images_directory'), $newFilename);
                $sanPham->setHinhAnh($newFilename);
            } else {
                $sanPham->setHinhAnh('default.jpg');
            }
            $sanPham->setNgayTao(new \DateTime());
            $sanPham->setNgayCapNhat(new \DateTime());
            $entityManager->persist($sanPham);
            $entityManager->flush();
            return $this->redirectToRoute('app_admin_san_pham_index');
        }
        return $this->render('admin/san_pham/new.html.twig', ['san_pham' => $sanPham, 'form' => $form->createView()]);
    }

    #[Route('/{id}', name: 'app_admin_san_pham_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(SanPham $sanPham): Response
    {
        return $this->render('admin/san_pham/show.html.twig', ['san_pham' => $sanPham]);
    }

    #[Route('/{id}/edit', name: 'app_admin_san_pham_edit', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    public function edit(Request $request, SanPham $sanPham, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(SanPhamType::class, $sanPham);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('hinhAnh')->getData();
            if ($imageFile) {
                $newFilename = uniqid().'.'.$imageFile->guessExtension();
                $imageFile->move($this->getParameter('images_directory'), $newFilename);
                $sanPham->setHinhAnh($newFilename);
            }
            $sanPham->setNgayCapNhat(new \DateTime());
            $entityManager->flush();
            return $this->redirectToRoute('app_admin_san_pham_index');
        }
        return $this->render('admin/san_pham/edit.html.twig', [
            'san_pham' => $sanPham, 
            'form' => $form->createView()
        ]);
    }

    #[Route('/{id}/delete', name: 'app_admin_san_pham_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function delete(Request $request, SanPham $sanPham, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$sanPham->getId(), $request->request->get('_token'))) {
            $entityManager->remove($sanPham);
            $entityManager->flush();
        }
        return $this->redirectToRoute('app_admin_san_pham_index');
    }
}