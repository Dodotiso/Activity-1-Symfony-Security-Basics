<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class FurnitureController extends AbstractController
{
    #[Route('/furniture', name: 'app_furniture')]
    public function index(): Response
    {
        return $this->render('furniture/index.html.twig', [
            'controller_name' => 'FurnitureController',
        ]);
    }
}
