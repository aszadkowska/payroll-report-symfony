<?php

namespace App\Modules\HR\Domain\BonusPolicy;

use App\Shared\Domain\ValueObject\Money;
use App\Shared\Domain\ValueObject\YearsWorked;

final class FixedPerYearBonusPolicy implements BonusPolicy
{
    public function __construct(
        private Money $amountPerYear,
        private ?int $yearsLimit = null
    ) {
    }

    public function calculateBonus(Money $baseSalary, YearsWorked $yearsWorked): Money
    {
        $years = $yearsWorked->value();

        if ($this->yearsLimit !== null) {
            $years = min($years, $this->yearsLimit);
        }

        return $this->amountPerYear->multiplyInt($years);
    }

    public function bonusType(): BonusType
    {
        return BonusType::Fixed;
    }
}
