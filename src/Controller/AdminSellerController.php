<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AdminSellerController extends AbstractController
{
    #[Route('/admin/sellers', name: 'admin_sellers')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $sellers = $entityManager->getRepository(User::class)->findBy([
            'roles' => ['ROLE_SELLER']
        ]);

        return $this->render('admin_seller/index.html.twig', [
            'sellers' => $sellers,
        ]);
    }

    #[Route('/admin/seller/verify/{id}', name: 'verify_seller')]
    public function verifySeller(User $user, EntityManagerInterface $entityManager): Response
    {
        $user->setIsVerifiedSeller(true);
        $entityManager->flush();

        $this->addFlash('success', $user->getEmail() . ' has been verified successfully!');
        return $this->redirectToRoute('admin_sellers');
    }

    #[Route('/admin/seller/unverify/{id}', name: 'unverify_seller')]
    public function unverifySeller(User $user, EntityManagerInterface $entityManager): Response
    {
        $user->setIsVerifiedSeller(false);
        $entityManager->flush();

        $this->addFlash('warning', $user->getEmail() . ' has been unverified!');
        return $this->redirectToRoute('admin_sellers');
    }
}
