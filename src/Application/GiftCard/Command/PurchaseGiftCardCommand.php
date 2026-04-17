<?php

declare(strict_types=1);

namespace AsyncAmazonJp\Application\GiftCard\Command;

use AsyncAmazonJp\Domain\Bus\Command\Command;
use AsyncAmazonJp\Domain\GiftCard\ValueObject\Amount;
use AsyncAmazonJp\Domain\GiftCard\ValueObject\Currency;
use AsyncAmazonJp\Domain\GiftCard\ValueObject\ExternalReference;

/**
 *
 * Comando de aplicación para solicitar la compra de una GiftCard.
 *
 * @author bits.JuanDiaz <juan.diaz@bitsamericas.com>
 */
final class PurchaseGiftCardCommand implements Command
{
    public function __construct(
        public Amount $amount,
        public Currency $currency,
        public ?ExternalReference $externalReference = null,
    ) {
    }
}

