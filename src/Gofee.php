<?php

namespace Gofee\SDK;

use Gofee\SDK\Http\HttpClient;
use Gofee\SDK\Auth\TokenManager;
use Gofee\SDK\Exceptions\GofeeException;

class Gofee
{
    protected HttpClient $client;
    protected TokenManager $tokenManager;

    const SANDBOX_URL = 'https://api-dev.gofee.id/v1';
    const PROD_URL    = 'https://api.gofee.id/v1';

    public function __construct(array $config)
    {
        if (empty($config['key']) || empty($config['api_key'])) {
            throw new GofeeException('key and api_key are required');
        }

        $env = $config['env'] ?? 'sandbox';

        $baseUrl = $env === 'production'
            ? self::PROD_URL
            : self::SANDBOX_URL;

        $this->client = new HttpClient($baseUrl);

        $this->tokenManager = new TokenManager(
            $this->client,
            $config['key'],
            $config['api_key']
        );
    }

    protected function authHeaders(): array
    {
        return [
            'X-token' => $this->tokenManager->getToken()
        ];
    }

    /**
     * Inquiry Transaction
     */
    public function inquiry(array $payload): array
    {
        $response = $this->client->post(
            '/inquiry-transaction',
            $payload,
            $this->authHeaders()
        );

        if ($response['status'] !== true) {
            throw new GofeeException(
                $response['message'] ?? 'Inquiry failed',
                $response
            );
        }

        return $response['data'][0];
    }

    /**
     * Create Transaction
     */
    public function createTransaction(string $inquiryToken): array
    {
        $response = $this->client->post(
            '/create-transaction',
            [
                'inquiry_token' => $inquiryToken
            ],
            $this->authHeaders()
        );

        if ($response['status'] !== true) {
            throw new GofeeException(
                $response['message'] ?? 'Create transaction failed',
                $response
            );
        }

        return $response['data'];
    }
}
