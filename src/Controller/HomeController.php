<?php

namespace App\Controller;

use App\Service\SpotifyTokenService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(SpotifyTokenService $spotify): Response
    {
        $token = $spotify->getToken();
        
        return $this->render('home/index.html.twig', [
            'page_title' => 'ListenMyMood 🎧',
        ]);
    }
}
