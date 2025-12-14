<?php

declare(strict_types=1);

namespace App\Tests\Unit\Shared;

use App\Shared\Domain\ValueObject\Money;
use PHPUnit\Framework\TestCase;

final class MoneyTest extends TestCase
{
    public function test_to_decimal_string_formats_positive_and_negative_values(): void
    {
        $this->assertSame('0.00', Money::fromMinor(0, 'PLN')->toDecimalString());
        $this->assertSame('1.23', Money::fromMinor(123, 'PLN')->toDecimalString());
        $this->assertSame('-1.23', Money::fromMinor(-123, 'PLN')->toDecimalString());
    }

    public function test_add_and_subtract_require_same_currency(): void
    {
        $a = Money::fromMinor(100, 'PLN');
        $b = Money::fromMinor(50, 'PLN');

        $this->assertSame('1.50', $a->add($b)->toDecimalString());
        $this->assertSame('0.50', $a->subtract($b)->toDecimalString());

        $this->expectException(\LogicException::class);
        $a->add(Money::fromMinor(1, 'EUR'));
    }

    public function test_multiply_by_ratio_rounds_half_up(): void
    {
        $this->assertSame('0.50', Money::fromMinor(100, 'PLN')->multiplyByRatio(1, 2)->toDecimalString());

        $this->assertSame('0.33', Money::fromMinor(100, 'PLN')->multiplyByRatio(1, 3)->toDecimalString());

        $this->assertSame('0.67', Money::fromMinor(100, 'PLN')->multiplyByRatio(2, 3)->toDecimalString());

        $this->assertSame('-0.67', Money::fromMinor(-100, 'PLN')->multiplyByRatio(2, 3)->toDecimalString());
    }

    public function test_multiply_by_ratio_rejects_zero_denominator(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Money::fromMinor(100, 'PLN')->multiplyByRatio(1, 0);
    }
}
