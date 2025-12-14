<?php

declare(strict_types=1);

namespace App\Modules\Payroll\Application\Query;

use App\Modules\HR\Domain\Repository\EmployeeReadRepository;
use App\Modules\Payroll\Domain\PayrollCalculator;
use App\Modules\Payroll\Domain\PayrollEntry;
use Symfony\Component\Clock\ClockInterface;

final class GetPayrollReportHandler
{
    public function __construct(
        private readonly EmployeeReadRepository $employeeReadRepository,
        private readonly PayrollCalculator $calculator,
        private readonly ClockInterface $clock,
    ) {
    }

    /**
     * @return PayrollEntry[]
     */
    public function __invoke(GetPayrollReportQuery $query): array
    {
        $employees = $this->employeeReadRepository->search(
            $query->department,
            $query->firstName,
            $query->lastName,
        );

        $now = $this->clock->now();

        $effectiveDate = (new \DateTimeImmutable(
            $now->format('Y-m-01 00:00:00'),
            $now->getTimezone()
        ));

        $entries = [];
        foreach ($employees as $employee) {
            $entries[] = $this->calculator->calculate($employee, $effectiveDate);
        }

        $this->sortEntries($entries, $query->sortBy ?? PayrollSort::DEFAULT, $query->sortDirection);

        return $entries;
    }

    /**
     * @param PayrollEntry[] $entries
     */
    private function sortEntries(array &$entries, string $sortBy, string $direction): void
    {
        $multiplier = $direction === 'asc' ? 1 : -1;

        usort($entries, function (PayrollEntry $a, PayrollEntry $b) use ($sortBy, $multiplier): int {
            return match ($sortBy) {
                PayrollSort::NAME =>
                    $multiplier * strcmp($a->firstName(), $b->firstName()),

                PayrollSort::SURNAME =>
                    $multiplier * strcmp($a->lastName(), $b->lastName()),

                PayrollSort::DEPARTMENT =>
                    $multiplier * strcmp($a->departmentName(), $b->departmentName()),

                PayrollSort::BASE =>
                    $multiplier * $a->baseSalary()->compareTo($b->baseSalary()),

                PayrollSort::BONUS =>
                    $multiplier * $a->bonusAmount()->compareTo($b->bonusAmount()),

                PayrollSort::BONUS_TYPE =>
                    $multiplier * strcmp($a->bonusType()->value, $b->bonusType()->value),

                PayrollSort::TOTAL =>
                    $multiplier * $a->totalSalary()->compareTo($b->totalSalary()),

                default =>
                    $multiplier * strcmp($a->lastName(), $b->lastName()),
            };
        });
    }
}
