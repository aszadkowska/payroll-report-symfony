<?php

declare(strict_types=1);

namespace App\Shared\Domain\ValueObject;

final class Money
{
    private function __construct(
        private readonly int $minor,
        private readonly string $currency,
    ) {
    }

    public static function fromMinor(int $minor, string $currency): self
    {
        return new self($minor, strtoupper(trim($currency)));
    }

    public static function zero(string $currency): self
    {
        return new self(0, strtoupper(trim($currency)));
    }

    public function currency(): string
    {
        return $this->currency;
    }

    public function add(self $other): self
    {
        $this->assertSameCurrency($other);
        return new self($this->minor + $other->minor, $this->currency);
    }

    public function subtract(self $other): self
    {
        $this->assertSameCurrency($other);
        return new self($this->minor - $other->minor, $this->currency);
    }

    public function multiplyByRatio(int $numerator, int $denominator): self
    {
        if ($denominator === 0) {
            throw new \InvalidArgumentException('Denominator cannot be 0.');
        }

        $product = $this->minor * $numerator;

        $sign = $product < 0 ? -1 : 1;
        $abs = abs($product);

        $q = intdiv($abs, $denominator);
        $r = $abs % $denominator;

        if ($r * 2 >= $denominator) {
            $q++;
        }

        return new self($sign * $q, $this->currency);
    }

    public function toDecimalString(): string
    {
        $sign = $this->minor < 0 ? '-' : '';
        $abs = abs($this->minor);

        return sprintf('%s%d.%02d', $sign, intdiv($abs, 100), $abs % 100);
    }

    public function multiplyInt(int $factor): self
    {
        return new self($this->minor * $factor, $this->currency);
    }

    public function compareTo(self $other): int
    {
        $this->assertSameCurrency($other);

        return $this->minor <=> $other->minor;
    }

    private function assertSameCurrency(self $other): void
    {
        if ($this->currency !== $other->currency) {
            throw new \LogicException('Currency mismatch.');
        }
    }
}
