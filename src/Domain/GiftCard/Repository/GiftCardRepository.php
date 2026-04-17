<?php

declare(strict_types=1);

namespace AsyncAmazonJp\Domain\GiftCard\Repository;

use AsyncAmazonJp\Domain\GiftCard\Model\GiftCard;
use AsyncAmazonJp\Domain\GiftCard\ValueObject\GiftCardId;

/**
 *
 * Contrato de persistencia para el agregado GiftCard.
 *
 * @author bits.JuanDiaz <juan.diaz@bitsamericas.com>
 */
interface GiftCardRepository
{
    public function save(GiftCard $giftCard): void;

    public function findById(GiftCardId $id): ?GiftCard;
}

