<?php

declare(strict_types=1);

namespace AsyncAmazonJp\Infrastructure\GiftCard\Provider\Amazon;

use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 *
 * Cliente HTTP de bajo nivel contra Amazon Incentives API.
 * Se encarga de construir y enviar las peticiones HTTP, incluyendo autenticación básica.
 *
 * @author bits.JuanDiaz <juan.diaz@bitsamericas.com>
 */
final readonly class AmazonGiftCardClient
{
    public function __construct(
        private HttpClientInterface $httpClient,
        private string $baseUrl,
        private string $apiKey,
        private string $partnerId,
        private string $region,
    ) {
    }

    public function createGiftCard(array $payload): array
    {
        // TODO: completar detalles de endpoint y firma según documentación oficial.
        $response = $this->httpClient->request('POST', rtrim($this->baseUrl, '/') . '/CreateGiftCard', [
            'json' => $payload,
            'headers' => $this->defaultHeaders(),
        ]);

        return $response->toArray(false);
    }

    public function getGiftCardActivity(array $payload): array
    {
        $response = $this->httpClient->request('POST', rtrim($this->baseUrl, '/') . '/GetGiftCardActivity', [
            'json' => $payload,
            'headers' => $this->defaultHeaders(),
        ]);

        return $response->toArray(false);
    }

    private function defaultHeaders(): array
    {
        return [
            'x-api-key' => $this->apiKey,
            'x-amz-pay-partner-id' => $this->partnerId,
            'x-amz-pay-region' => $this->region,
            'Content-Type' => 'application/json',
        ];
    }
}

