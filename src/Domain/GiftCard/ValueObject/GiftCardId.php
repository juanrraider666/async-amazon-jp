<?php

declare(strict_types=1);

namespace AsyncAmazonJp\Domain\GiftCard\ValueObject;

use AsyncAmazonJp\Domain\ValueObject\Uuid;

/**
 *
 * Identificador de GiftCard en el dominio.
 * Se apoya en el ValueObject genérico Uuid para mantener consistencia.
 *
 * @author bits.JuanDiaz <juan.diaz@bitsamericas.com>
 */
final class GiftCardId extends Uuid
{
}

