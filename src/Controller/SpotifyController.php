<?php

namespace App\Controller;

use App\Service\SpotifyApiService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/search', name: 'app_search')]
final class SpotifyController extends AbstractController
{
    private SpotifyApiService $spotifyApiService;

    public function __construct(SpotifyApiService $spotifyApiService)
    {
        $this->spotifyApiService = $spotifyApiService;
    }

    #[Route('/playlist', name: '_playlist', methods: ['GET'])]
    public function searchPlaylist(Request $request): JsonResponse
    {
        $query = $request->query->get('q', '');
        $result = $this->spotifyApiService->searchPlaylists($query);

        return new JsonResponse($result);
    }

    #[Route('/playlist/{id}/tracks', name: '_playlist_tracks')]
    public function searchPlaylistTracks(string $id,): JsonResponse
    {
        $result = $this->spotifyApiService->getPlaylistTracks($id);

        return new JsonResponse($result);
    }
}
