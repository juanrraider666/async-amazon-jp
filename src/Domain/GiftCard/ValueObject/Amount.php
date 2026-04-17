<?php

declare(strict_types=1);

namespace AsyncAmazonJp\Domain\GiftCard\ValueObject;

/**
 *
 * Representa un monto monetario positivo con una escala fija.
 * Se modela como string para evitar problemas de precisión con floats.
 *
 * @author bits.JuanDiaz <juan.diaz@bitsamericas.com>
 */
final readonly class Amount
{
    private string $value;

    public function __construct(string $value)
    {
        $normalized = $this->normalize($value);
        $this->assertPositive($normalized);

        $this->value = $normalized;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    private function normalize(string $value): string
    {
        if (!is_numeric($value)) {
            throw new \InvalidArgumentException(sprintf('<%s> expects a numeric string, <%s> given.', self::class, $value));
        }

        return number_format((float) $value, 2, '.', '');
    }

    private function assertPositive(string $value): void
    {
        if ((float) $value <= 0.0) {
            throw new \InvalidArgumentException(sprintf('<%s> does not allow non-positive values <%s>.', self::class, $value));
        }
    }
}

