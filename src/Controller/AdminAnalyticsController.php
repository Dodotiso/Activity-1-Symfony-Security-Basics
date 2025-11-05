<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AdminAnalyticsController extends AbstractController
{
    #[Route('/admin/analytics', name: 'admin_analytics')]
    public function index(): Response
    {
        // Mock analytics data — as if -- replace if there is db
        $stats = [
            'totalUsers' => 0,
            'verifiedSellers' => 0,
            'defectReports' => 0,
            'resolvedDefects' => 0,
        ];

        return $this->render('admin_analytics/index.html.twig', [
            'stats' => $stats,
        ]);
    }
}
