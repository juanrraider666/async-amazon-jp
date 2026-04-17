<?php

declare(strict_types=1);

namespace AsyncAmazonJp\Domain\GiftCard\ValueObject;

/**
 *
 * Código reclamable de la GiftCard tal como se entrega al usuario.
 *
 * @author bits.JuanDiaz <juan.diaz@bitsamericas.com>
 */
final readonly class ClaimCode implements \Stringable
{
    public function __construct(private string $value)
    {
        $this->assertNotEmpty($value);
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }

    private function assertNotEmpty(string $value): void
    {
        if ('' === trim($value)) {
            throw new \InvalidArgumentException(sprintf('<%s> does not allow empty claim codes.', self::class));
        }
    }
}

