<?php

declare(strict_types=1);

namespace App\Modules\HR\Domain\BonusPolicy;

use App\Shared\Domain\ValueObject\Money;
use App\Shared\Domain\ValueObject\Percentage;
use App\Shared\Domain\ValueObject\YearsWorked;

final class PercentagePerYearBonusPolicy implements BonusPolicy
{
    public function __construct(
        private readonly Percentage $percentagePerYear,
        private readonly ?int $yearsLimit = null,
    ) {
    }

    public function calculateBonus(Money $baseSalary, YearsWorked $yearsWorked): Money
    {
        $years = $yearsWorked->value();
        if ($this->yearsLimit !== null) {
            $years = min($years, $this->yearsLimit);
        }
        if ($years <= 0) {
            return Money::zero($baseSalary->currency());
        }

        [$num, $den] = $this->percentagePerYear->growthRatio();

        $salary = $baseSalary;
        for ($i = 0; $i < $years; $i++) {
            $salary = $salary->multiplyByRatio($num, $den);
        }

        return $salary->subtract($baseSalary);
    }

    public function bonusType(): BonusType
    {
        return BonusType::Percentage;
    }
}
