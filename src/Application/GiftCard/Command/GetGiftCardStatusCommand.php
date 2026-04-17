<?php

declare(strict_types=1);

namespace AsyncAmazonJp\Application\GiftCard\Command;

use AsyncAmazonJp\Domain\Bus\Command\Command;
use AsyncAmazonJp\Domain\GiftCard\ValueObject\GiftCardId;

/**
 *
 * Comando de aplicación para consultar el estado de una GiftCard.
 *
 * @author bits.JuanDiaz <juan.diaz@bitsamericas.com>
 */
final class GetGiftCardStatusCommand implements Command
{
    public function __construct(public GiftCardId $giftCardId)
    {
    }
}

