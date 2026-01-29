<?php

namespace Gofee\SDK\Auth;

use Gofee\SDK\Http\HttpClient;
use Gofee\SDK\Exceptions\AuthException;

class TokenManager
{
    protected HttpClient $client;
    protected string $key;
    protected string $apiKey;

    protected ?string $token = null;
    protected int $expiredAt = 0;

    public function __construct(HttpClient $client, string $key, string $apiKey)
    {
        $this->client  = $client;
        $this->key     = $key;
        $this->apiKey  = $apiKey;
    }

    public function getToken(): string
    {
        if (!$this->token || time() >= $this->expiredAt) {
            $this->generateToken();
        }

        return $this->token;
    }

    protected function generateToken(): void
    {
        $response = $this->client->post('/generate-token', [
            'key'     => $this->key,
            'api_key' => $this->apiKey,
        ]);

        if (!isset($response['status']) || $response['status'] !== true) {
            throw new AuthException(
                $response['message'] ?? 'Failed to generate token',
                $response
            );
        }

        $this->token = $response['data']['token'];

        // token valid 10 menit → refresh lebih cepat (9 menit)
        $this->expiredAt = time() + (9 * 60);
    }
}
