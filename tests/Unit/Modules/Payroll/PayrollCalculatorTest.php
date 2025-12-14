<?php

declare(strict_types=1);

namespace App\Tests\Unit\Modules\Payroll;

use App\Modules\HR\Domain\BonusPolicy\FixedPerYearBonusPolicy;
use App\Modules\HR\Domain\BonusPolicy\PercentagePerYearBonusPolicy;
use App\Modules\HR\Domain\Department;
use App\Modules\HR\Domain\Employee;
use App\Modules\Payroll\Domain\PayrollCalculator;
use App\Shared\Domain\ValueObject\Money;
use App\Shared\Domain\ValueObject\Percentage;
use App\Shared\Domain\ValueObject\Uuid;
use PHPUnit\Framework\TestCase;

final class PayrollCalculatorTest extends TestCase
{
    public function test_calculates_fixed_bonus_entry(): void
    {
        $dept = new Department(
            Uuid::fromString('550e8400-e29b-41d4-a716-446655440000'),
            'HR',
            new FixedPerYearBonusPolicy(Money::fromMinor(10000, 'PLN'), 10)
        );

        $employee = new Employee(
            Uuid::fromString('9b2e0e70-7f76-4c9f-bf9e-647dc6ae1b11'),
            'Adam',
            'Kowalski',
            $dept,
            new \DateTimeImmutable('2010-01-01'),
            Money::fromMinor(100000, 'PLN')
        );

        $calc = new PayrollCalculator();
        $entry = $calc->calculate($employee, new \DateTimeImmutable('2025-12-01'));

        $this->assertSame('Adam', $entry->firstName());
        $this->assertSame('Kowalski', $entry->lastName());
        $this->assertSame('HR', $entry->departmentName());
        $this->assertSame('1000.00', $entry->baseSalary()->toDecimalString());
        $this->assertSame('1000.00', $entry->bonusAmount()->toDecimalString());
        $this->assertSame('2000.00', $entry->totalSalary()->toDecimalString());
    }

    public function test_calculates_percentage_bonus_entry(): void
    {
        $dept = new Department(
            Uuid::fromString('6fa459ea-ee8a-3ca4-894e-db77e160355e'),
            'Customer Service',
            new PercentagePerYearBonusPolicy(Percentage::fromBps(1000), null)
        );

        $employee = new Employee(
            Uuid::fromString('8f14e45f-ceea-47a2-bb0a-322a4a8a2eb1'),
            'Ania',
            'Nowak',
            $dept,
            new \DateTimeImmutable('2020-12-01'),
            Money::fromMinor(110000, 'PLN')
        );

        $calc = new PayrollCalculator();
        $entry = $calc->calculate($employee, new \DateTimeImmutable('2025-12-01'));

        $this->assertSame('1100.00', $entry->baseSalary()->toDecimalString());
        $this->assertSame('671.56', $entry->bonusAmount()->toDecimalString());
        $this->assertSame('1771.56', $entry->totalSalary()->toDecimalString());
    }
}
