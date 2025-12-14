<?php

declare(strict_types=1);

namespace App\Tests\Modules\HR;

use App\Modules\HR\Domain\BonusPolicy\PercentagePerYearBonusPolicy;
use App\Shared\Domain\ValueObject\Money;
use App\Shared\Domain\ValueObject\Percentage;
use App\Shared\Domain\ValueObject\YearsWorked;
use PHPUnit\Framework\TestCase;

final class PercentagePerYearBonusPolicyTest extends TestCase
{
    private function moneyMinor(int $minor): Money
    {
        return Money::fromMinor($minor, 'PLN');
    }

    private function pctBps(int $bps): Percentage
    {
        return Percentage::fromBps($bps);
    }

    public function test_calculates_compound_bonus_without_limit(): void
    {
        $policy = new PercentagePerYearBonusPolicy(
            percentagePerYear: $this->pctBps(1000),
            yearsLimit: null
        );

        $base = $this->moneyMinor(110000);
        $bonus = $policy->calculateBonus($base, new YearsWorked(5));

        $this->assertSame('671.56', $bonus->toDecimalString());
    }

    public function test_respects_years_limit_for_percentage(): void
    {
        $policy = new PercentagePerYearBonusPolicy(
            percentagePerYear: $this->pctBps(1000),
            yearsLimit: 2
        );

        $base = $this->moneyMinor(100000);
        $bonus = $policy->calculateBonus($base, new YearsWorked(5));

        $this->assertSame('210.00', $bonus->toDecimalString());
    }
}
