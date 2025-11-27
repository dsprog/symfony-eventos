<?php

namespace App\Controller\Panel;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class EventController extends AbstractController
{
    #[Route('/panel/events', name: 'app_panel_event')]
    public function index(): JsonResponse
    {
        return $this->json([
            'message' => 'Welcome to your new controller! :)',
            'path' => 'src/Controller/Panel/EventController.php',
        ]);
    }

    #[Route('/panel/events/{event}', name: '_show')]
    public function show(string $event): JsonResponse
    {
        return $this->json([
            'message' => 'Event: ' . $event,
            'path' => 'src/Controller/Panel/EventController.php',
        ]);
    }
}
