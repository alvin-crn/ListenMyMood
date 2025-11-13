<?php

namespace App\Service;

use App\Service\SpotifyTokenService;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class SpotifyApiService
{
  private $client;
  private $spotifyTokenService;

  public function __construct(HttpClientInterface $client, SpotifyTokenService $spotifyTokenService)
  {
    $this->client = $client;
    $this->spotifyTokenService = $spotifyTokenService;
  }

  // Chercher des playlists avec un mot clé
  public function searchPlaylists(string $query, int $limit = 25, string $market = 'FR'): ?array
  {
    if (!$this->spotifyTokenService->getToken()) {
      throw new \Exception('Access token not set.');
    }

    $url = 'https://api.spotify.com/v1/search';

    $response = $this->client->request('GET', $url, [
      'headers' => [
        'Authorization' => 'Bearer ' . $this->spotifyTokenService->getToken(),
        'Accept' => 'application/json',
      ],
      'query' => [
        'q' => $query,
        'type' => 'playlist',
        'limit' => $limit,
        'market' => $market,
      ],
    ]);

    $data = $response->toArray(false);

    return array_values(array_filter($data['playlists']['items'] ?? []));
  }

  // Chercher les musiques d'une playlist
  public function getPlaylistTracks(string $playlistId, int $limit = 50, string $market = 'FR'): array
  {
    if (!$this->spotifyTokenService->getToken()) {
      throw new \Exception('Access token not set.');
    }

    $url = "https://api.spotify.com/v1/playlists/{$playlistId}/tracks";

    $response = $this->client->request('GET', $url, [
      'headers' => [
        'Authorization' => 'Bearer ' . $this->spotifyTokenService->getToken(),
      ],
      'query' => [
        'limit' => $limit,
        'market' => $market,
      ],
    ]);

    $data = $response->toArray();

    $tracks = array_map(function ($item) {
      $track = $item['track'] ?? null;
      if (!$track) {
        return null;
      }

      return [
        'id' => $track['id'] ?? null,
        'name' => $track['name'] ?? 'Titre inconnu',
        'artists' => array_column($track['artists'] ?? [], 'name'),
        'album' => [
          'name' => $track['album']['name'] ?? '',
          'url' => $track['album']['external_urls']['spotify'] ?? '#',
          'image' => $track['album']['images'][0]['url'] ?? '',
        ],
        'duration_ms' => $track['duration_ms'] ?? 0,
        'preview_url' => $track['preview_url'] ?? null,
        'spotify_url' => $track['external_urls']['spotify'] ?? null,
      ];
    }, $data['items'] ?? []);

    return array_values(array_filter($tracks));
  }
}
