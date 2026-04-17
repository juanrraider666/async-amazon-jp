<?php

declare(strict_types=1);

namespace AsyncAmazonJp\Domain\GiftCard\Model;

use AsyncAmazonJp\Domain\GiftCard\ValueObject\Amount;
use AsyncAmazonJp\Domain\GiftCard\ValueObject\ClaimCode;
use AsyncAmazonJp\Domain\GiftCard\ValueObject\Currency;
use AsyncAmazonJp\Domain\GiftCard\ValueObject\ExternalReference;
use AsyncAmazonJp\Domain\GiftCard\ValueObject\GiftCardId;

/**
 *
 * Agregado raíz para representar una GiftCard comprada a un proveedor externo.
 *
 * @author bits.JuanDiaz <juan.diaz@bitsamericas.com>
 */
final class GiftCard
{
    public function __construct(
        private readonly GiftCardId $id,
        private readonly Amount $amount,
        private readonly Currency $currency,
        private ?ClaimCode $claimCode,
        private GiftCardStatus $status,
        private readonly string $provider,
        private readonly ?string $providerRequestId,
        private readonly ?ExternalReference $externalReference,
        private readonly \DateTimeImmutable $createdAt,
        private \DateTimeImmutable $updatedAt,
    ) {
    }

    public function getId(): GiftCardId
    {
        return $this->id;
    }

    public function getAmount(): Amount
    {
        return $this->amount;
    }

    public function getCurrency(): Currency
    {
        return $this->currency;
    }

    public function getClaimCode(): ?ClaimCode
    {
        return $this->claimCode;
    }

    public function getStatus(): GiftCardStatus
    {
        return $this->status;
    }

    public function getProvider(): string
    {
        return $this->provider;
    }

    public function getProviderRequestId(): ?string
    {
        return $this->providerRequestId;
    }

    public function getExternalReference(): ?ExternalReference
    {
        return $this->externalReference;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function markAsActive(ClaimCode $claimCode): void
    {
        $this->claimCode = $claimCode;
        $this->status    = GiftCardStatus::ACTIVE;
        $this->touch();
    }

    public function markAsFailed(): void
    {
        $this->status = GiftCardStatus::FAILED;
        $this->touch();
    }

    public function cancel(): void
    {
        $this->status = GiftCardStatus::CANCELLED;
        $this->touch();
    }

    private function touch(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }
}

