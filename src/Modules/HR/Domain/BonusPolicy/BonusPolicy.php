<?php

namespace App\Modules\HR\Domain\BonusPolicy;

use App\Shared\Domain\ValueObject\Money;
use App\Shared\Domain\ValueObject\YearsWorked;

interface BonusPolicy
{
    public function calculateBonus(
        Money $baseSalary,
        YearsWorked $yearsWorked
    ): Money;

    public function bonusType(): BonusType;
}
