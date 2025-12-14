<?php

namespace App\Modules\Payroll\Domain;

use App\Modules\HR\Domain\Employee;
use App\Shared\Domain\ValueObject\YearsWorked;

final class PayrollCalculator
{
    public function calculate(Employee $employee, \DateTimeImmutable $forDate): PayrollEntry
    {
        $yearsWorked = YearsWorked::between($employee->hireDate(), $forDate);

        $baseSalary = $employee->baseSalary();
        $bonusPolicy = $employee->department()->bonusPolicy();

        $bonusAmount = $bonusPolicy->calculateBonus($baseSalary, $yearsWorked);
        $total = $baseSalary->add($bonusAmount);

        return new PayrollEntry(
            $employee->firstName(),
            $employee->lastName(),
            $employee->department()->name(),
            $baseSalary,
            $bonusAmount,
            $bonusPolicy->bonusType(),
            $total
        );
    }
}
