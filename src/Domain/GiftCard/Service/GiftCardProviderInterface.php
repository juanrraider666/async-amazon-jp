<?php

declare(strict_types=1);

namespace AsyncAmazonJp\Domain\GiftCard\Service;

use AsyncAmazonJp\Domain\GiftCard\Model\GiftCard;
use AsyncAmazonJp\Domain\GiftCard\ValueObject\Amount;
use AsyncAmazonJp\Domain\GiftCard\ValueObject\Currency;
use AsyncAmazonJp\Domain\GiftCard\ValueObject\ExternalReference;
use AsyncAmazonJp\Domain\GiftCard\ValueObject\GiftCardId;

/**
 *
 * Abstracción de proveedor de GiftCards (Amazon Incentives u otros).
 * Oculta detalles de HTTP, autenticación y modelo de datos del proveedor.
 *
 * @author bits.JuanDiaz <juan.diaz@bitsamericas.com>
 */
interface GiftCardProviderInterface
{
    public function purchaseGiftCard(
        Amount $amount,
        Currency $currency,
        ?ExternalReference $externalReference = null
    ): GiftCard;

    public function getGiftCardStatus(GiftCardId $giftCardId): GiftCard;
}

