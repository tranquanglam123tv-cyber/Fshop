<?php

namespace App\Controller\Admin;

use App\Entity\ContactConfig;
use App\Repository\ContactConfigRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/contact-config')]
class ContactConfigController extends AbstractController
{
    #[Route('/', name: 'admin_contact_index')]
    public function index(ContactConfigRepository $repo, Request $request, EntityManagerInterface $em): Response
    {
        // Lấy bản ghi đầu tiên, nếu chưa có thì tạo mới
        $config = $repo->findOneBy([]) ?: new ContactConfig();

        if ($request->isMethod('POST')) {
            $config->setAddress($request->request->get('address'));
            $config->setEmail($request->request->get('email'));
            $config->setHotline($request->request->get('hotline'));
            $config->setZalo($request->request->get('zalo'));
            $config->setFacebook($request->request->get('facebook'));
            $config->setTiktok($request->request->get('tiktok'));

            $em->persist($config);
            $em->flush();
            
            $this->addFlash('success', 'Đã cập nhật thông tin liên hệ mới nhất!');
            return $this->redirectToRoute('admin_contact_index');
        }

        return $this->render('admin/contact_config/index.html.twig', [
            'config' => $config
        ]);
    }
}