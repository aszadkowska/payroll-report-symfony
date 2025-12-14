<?php

declare(strict_types=1);

namespace App\Tests\Unit\Modules\Payroll;

use App\Modules\HR\Domain\BonusPolicy\FixedPerYearBonusPolicy;
use App\Modules\HR\Domain\BonusPolicy\PercentagePerYearBonusPolicy;
use App\Modules\HR\Domain\Department;
use App\Modules\HR\Domain\Employee;
use App\Modules\HR\Domain\Repository\EmployeeReadRepository;
use App\Modules\Payroll\Application\Query\GetPayrollReportHandler;
use App\Modules\Payroll\Application\Query\GetPayrollReportQuery;
use App\Modules\Payroll\Application\Query\PayrollSort;
use App\Modules\Payroll\Domain\PayrollCalculator;
use App\Shared\Domain\ValueObject\Money;
use App\Shared\Domain\ValueObject\Percentage;
use App\Shared\Domain\ValueObject\Uuid;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Clock\MockClock;

final class GetPayrollReportHandlerTest extends TestCase
{
    public function test_filters_are_passed_and_results_are_sorted_by_total_desc(): void
    {
        $repo = new class() implements EmployeeReadRepository {
            public ?string $department = null;
            public ?string $firstName = null;
            public ?string $lastName = null;

            public function search(?string $department, ?string $firstName, ?string $lastName): array
            {
                $this->department = $department;
                $this->firstName = $firstName;
                $this->lastName = $lastName;

                return [self::employee1(), self::employee2()];
            }

            public function ofId(string $id): ?Employee
            {
                return null;
            }

            private static function employee2(): Employee
            {
                $dept = new Department(
                    Uuid::fromString('550e8400-e29b-41d4-a716-446655440000'),
                    'HR',
                    new FixedPerYearBonusPolicy(Money::fromMinor(10000, 'PLN'), 10)
                );

                return new Employee(
                    Uuid::fromString('9b2e0e70-7f76-4c9f-bf9e-647dc6ae1b11'),
                    'Adam',
                    'Kowalski',
                    $dept,
                    new \DateTimeImmutable('2010-01-01'),
                    Money::fromMinor(100000, 'PLN')
                );
            }

            private static function employee1(): Employee
            {
                $dept = new Department(
                    Uuid::fromString('6fa459ea-ee8a-3ca4-894e-db77e160355e'),
                    'Customer Service',
                    new PercentagePerYearBonusPolicy(Percentage::fromBps(1000), null)
                );

                return new Employee(
                    Uuid::fromString('8f14e45f-ceea-47a2-bb0a-322a4a8a2eb1'),
                    'Ania',
                    'Nowak',
                    $dept,
                    new \DateTimeImmutable('2020-12-01'),
                    Money::fromMinor(110000, 'PLN')
                );
            }
        };

        $clock = new MockClock(new \DateTimeImmutable('2025-12-14 12:00:00', new \DateTimeZone('UTC')));

        $handler = new GetPayrollReportHandler($repo, new PayrollCalculator(), $clock);

        $entries = $handler(new GetPayrollReportQuery(
            department: 'HR',
            firstName: 'A',
            lastName: null,
            sortBy: PayrollSort::TOTAL,
            sortDirection: 'desc'
        ));

        $this->assertSame('HR', $repo->department);
        $this->assertSame('A', $repo->firstName);
        $this->assertNull($repo->lastName);

        $this->assertSame('Adam', $entries[0]->firstName());
        $this->assertSame('Ania', $entries[1]->firstName());
    }
}
