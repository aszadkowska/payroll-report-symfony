<?php

namespace App\Modules\Payroll\Domain;

use App\Modules\HR\Domain\BonusPolicy\BonusType;
use App\Shared\Domain\ValueObject\Money;

final class PayrollEntry
{
    public function __construct(
        private string $firstName,
        private string $lastName,
        private string $departmentName,
        private Money $baseSalary,
        private Money $bonusAmount,
        private BonusType $bonusType,
        private Money $totalSalary
    ) {
    }

    public function firstName(): string
    {
        return $this->firstName;
    }
    public function lastName(): string
    {
        return $this->lastName;
    }
    public function departmentName(): string
    {
        return $this->departmentName;
    }
    public function baseSalary(): Money
    {
        return $this->baseSalary;
    }
    public function bonusAmount(): Money
    {
        return $this->bonusAmount;
    }
    public function bonusType(): BonusType
    {
        return $this->bonusType;
    }
    public function totalSalary(): Money
    {
        return $this->totalSalary;
    }
}
