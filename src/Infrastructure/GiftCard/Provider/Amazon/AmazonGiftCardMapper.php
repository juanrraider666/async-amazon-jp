<?php

declare(strict_types=1);

namespace AsyncAmazonJp\Infrastructure\GiftCard\Provider\Amazon;

use AsyncAmazonJp\Domain\GiftCard\Model\GiftCard;
use AsyncAmazonJp\Domain\GiftCard\Model\GiftCardStatus;
use AsyncAmazonJp\Domain\GiftCard\ValueObject\Amount;
use AsyncAmazonJp\Domain\GiftCard\ValueObject\ClaimCode;
use AsyncAmazonJp\Domain\GiftCard\ValueObject\Currency;
use AsyncAmazonJp\Domain\GiftCard\ValueObject\ExternalReference;
use AsyncAmazonJp\Domain\GiftCard\ValueObject\GiftCardId;
use AsyncAmazonJp\Domain\ValueObject\Uuid;

/**
 *
 * Encapsula la traducción entre payloads de Amazon y el modelo de dominio.
 *
 * @author bits.JuanDiaz <juan.diaz@bitsamericas.com>
 */
final class AmazonGiftCardMapper
{
    public function fromCreateGiftCardResponse(array $response, ?ExternalReference $externalReference): GiftCard
    {
        $now = new \DateTimeImmutable();

        return new GiftCard(
            new GiftCardId($response['giftCardId'] ?? (string) Uuid::random()),
            new Amount((string) $response['amount']['value']),
            new Currency($response['amount']['currencyCode']),
            isset($response['gcClaimCode']) ? new ClaimCode($response['gcClaimCode']) : null,
            GiftCardStatus::PENDING,
            'amazon_incentives',
            $response['creationRequestId'] ?? null,
            $externalReference,
            $now,
            $now,
        );
    }

    public function fromGetGiftCardActivityResponse(array $response, GiftCard $current): GiftCard
    {
        $status = $this->mapStatus($response['status'] ?? null) ?? $current->getStatus();

        if (isset($response['gcClaimCode'])) {
            $current->markAsActive(new ClaimCode($response['gcClaimCode']));
        }

        if ($status === GiftCardStatus::FAILED) {
            $current->markAsFailed();
        }

        if ($status === GiftCardStatus::CANCELLED) {
            $current->cancel();
        }

        return $current;
    }

    private function mapStatus(?string $providerStatus): ?GiftCardStatus
    {
        return match ($providerStatus) {
            'ACTIVE' => GiftCardStatus::ACTIVE,
            'FAILED' => GiftCardStatus::FAILED,
            'CANCELLED' => GiftCardStatus::CANCELLED,
            'PENDING' => GiftCardStatus::PENDING,
            default => null,
        };
    }
}

