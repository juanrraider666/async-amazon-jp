<?php

declare(strict_types=1);

namespace AsyncAmazonJp\Domain\GiftCard\ValueObject;

/**
 *
 * Moneda ISO 4217 de tres letras (por ejemplo, JPY, USD).
 *
 * @author bits.JuanDiaz <juan.diaz@bitsamericas.com>
 */
final readonly class Currency implements \Stringable
{
    private string $code;

    public function __construct(string $code)
    {
        $code = strtoupper($code);
        $this->assertValid($code);

        $this->code = $code;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function __toString(): string
    {
        return $this->code;
    }

    private function assertValid(string $code): void
    {
        if (!preg_match('/^[A-Z]{3}$/', $code)) {
            throw new \InvalidArgumentException(sprintf('<%s> expects a valid ISO 4217 code, <%s> given.', self::class, $code));
        }
    }
}

