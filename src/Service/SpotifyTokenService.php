<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Component\HttpFoundation\RequestStack;

class SpotifyTokenService
{
  public function __construct(
    private HttpClientInterface $client,
    private RequestStack $requestStack
  ) {}

  public function getToken(): string
  {
    $session = $this->requestStack->getSession();

    $token = $session->get('spotify_token');
    $expiresAt = $session->get('spotify_token_expires_at');

    if (!$token || $expiresAt < time()) {
      $newToken = $this->generateToken();

      $session->set('spotify_token', $newToken);
      $session->set('spotify_token_expires_at', time() + 3600);

      return $newToken;
    }

    return $token;
  }

  private function generateToken(): string
  {
    $response = $this->client->request('POST', 'https://accounts.spotify.com/api/token', [
      'body' => [
        'grant_type' => 'client_credentials',
      ],
      'headers' => [
        'Authorization' => 'Basic ' . base64_encode($_ENV['SPOTIFY_CLIENT_ID'] . ':' . $_ENV['SPOTIFY_CLIENT_SECRET']),
      ],
    ]);

    $data = $response->toArray();

    return $data['access_token'];
  }
}
