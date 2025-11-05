<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AdminDefectsController extends AbstractController
{
    #[Route('/admin/defects', name: 'admin_defects')]
    public function index(): Response
    {
        // Sample data for defect reports — later you can connect it to the database
        $defects = [
            [
                'id' => 1,
                'orderId' => 'ORD-1001',
                'buyer' => 'jane@example.com',
                'product' => 'Wireless Mouse',
                'issue' => 'Item not working properly',
                'status' => 'Pending',
            ],
            [
                'id' => 2,
                'orderId' => 'ORD-1002',
                'buyer' => 'john@example.com',
                'product' => 'Laptop Charger',
                'issue' => 'Received damaged cable',
                'status' => 'Resolved',
            ],
            [
                'id' => 3,
                'orderId' => 'ORD-1003',
                'buyer' => 'lucy@example.com',
                'product' => 'Bluetooth Headset',
                'issue' => 'Mic not functioning',
                'status' => 'Pending',
            ],
        ];

        return $this->render('admin_defects/index.html.twig', [
            'defects' => $defects,
        ]);
    }

    #[Route('/admin/defects/resolve/{id}', name: 'admin_resolve_defect')]
    public function resolve(int $id): Response
    {
        // Here you would normally update the defect status in the DB.
        // For now, it’s just a mock example.
        $this->addFlash('success', "Defect report #$id marked as resolved.");

        return $this->redirectToRoute('admin_defects');
    }
}
