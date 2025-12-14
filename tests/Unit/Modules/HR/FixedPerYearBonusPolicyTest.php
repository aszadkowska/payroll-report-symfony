<?php

declare(strict_types=1);

namespace App\Tests\Modules\HR;

use App\Modules\HR\Domain\BonusPolicy\FixedPerYearBonusPolicy;
use App\Shared\Domain\ValueObject\Money;
use App\Shared\Domain\ValueObject\YearsWorked;
use PHPUnit\Framework\TestCase;

final class FixedPerYearBonusPolicyTest extends TestCase
{
    private function moneyMinor(int $minor): Money
    {
        return Money::fromMinor($minor, 'PLN');
    }

    public function test_calculates_bonus_without_limit(): void
    {
        $policy = new FixedPerYearBonusPolicy(
            amountPerYear: $this->moneyMinor(10000),
            yearsLimit: null
        );

        $bonus = $policy->calculateBonus(
            $this->moneyMinor(100000),
            new YearsWorked(5)
        );

        $this->assertSame('500.00', $bonus->toDecimalString());
    }

    public function test_respects_years_limit(): void
    {
        $policy = new FixedPerYearBonusPolicy(
            amountPerYear: $this->moneyMinor(10000),
            yearsLimit: 10
        );

        $bonus = $policy->calculateBonus(
            $this->moneyMinor(100000),
            new YearsWorked(15)
        );

        $this->assertSame('1000.00', $bonus->toDecimalString());
    }
}
