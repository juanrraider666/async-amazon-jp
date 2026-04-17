<?php

declare(strict_types=1);

namespace AsyncAmazonJp\Domain\GiftCard\Model;

/**
 *
 * Estados posibles de una GiftCard dentro del dominio.
 *
 * @author bits.JuanDiaz <juan.diaz@bitsamericas.com>
 */
enum GiftCardStatus: string
{
    case PENDING = 'pending';
    case ACTIVE = 'active';
    case FAILED = 'failed';
    case CANCELLED = 'cancelled';
}

