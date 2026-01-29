<?php

namespace Gofee\SDK\Http;

use Gofee\SDK\Exceptions\GofeeException;

class HttpClient
{
    protected string $baseUrl;
    protected int $timeout = 30;

    public function __construct(string $baseUrl)
    {
        $this->baseUrl = rtrim($baseUrl, '/');
    }

    public function post(string $endpoint, array $payload = [], array $headers = []): array
    {
        $ch = curl_init($this->baseUrl . $endpoint);

        $httpHeaders = [
            'Content-Type: application/json'
        ];

        foreach ($headers as $key => $value) {
            $httpHeaders[] = $key . ': ' . $value;
        }

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_HTTPHEADER     => $httpHeaders,
            CURLOPT_TIMEOUT        => $this->timeout,
        ]);

        $response = curl_exec($ch);

        if ($response === false) {
            throw new GofeeException('Curl error: ' . curl_error($ch));
        }

        curl_close($ch);

        $decoded = json_decode($response, true);

        if (!is_array($decoded)) {
            throw new GofeeException('Invalid JSON response', $response);
        }

        return $decoded;
    }
}
