<?php

namespace App\Controller;

use App\Entity\NguoiDung;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Http\Authentication\UserAuthenticatorInterface;
use App\Security\LoginFormAuthenticator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class RegistrationController extends AbstractController
{
#[Route('/register', name: 'app_register')]
public function register(
    Request $request,
    EntityManagerInterface $em,
    UserPasswordHasherInterface $passwordHasher,
    UserAuthenticatorInterface $userAuthenticator,
    LoginFormAuthenticator $authenticator
): Response {

    if ($request->isMethod('POST')) {

        $email = $request->request->get('email');
        $phone = $request->request->get('phone');
        $username = $request->request->get('username');

        $existingUser = $em->getRepository(NguoiDung::class)
        ->createQueryBuilder('u')
        ->where('u.email = :email')
        ->orWhere('u.phoneNumber = :phone')
        ->orWhere('u.username = :username')
        ->setParameter('email', $email)
        ->setParameter('phone', $phone)
        ->setParameter('username', $username)
        ->getQuery()
        ->getOneOrNullResult();

        if ($existingUser) {
            $this->addFlash('error', 'Email / SĐT / Username đã tồn tại!');
            return $this->redirectToRoute('app_register');
        }

        $user = new NguoiDung();
        $user->setUsername($username);
        $user->setEmail($email);
        $user->setPhoneNumber($phone);
        $user->setFullName($request->request->get('fullname'));
        $user->setDiaChi($request->request->get('diachi'));
        $user->setRoles(['ROLE_USER']);

        $hashedPassword = $passwordHasher->hashPassword(
            $user,
            $request->request->get('password')
        );

        $user->setPassword($hashedPassword);

        $em->persist($user);
        $em->flush();

        return $userAuthenticator->authenticateUser(
            $user,
            $authenticator,
            $request
        );
    }

    return $this->render('security/register.html.twig');
}
}