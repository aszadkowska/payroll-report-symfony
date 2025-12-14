<?php

declare(strict_types=1);

namespace App\Modules\Payroll\Application\Query;

final class GetPayrollReportQuery
{
    public function __construct(
        public readonly ?string $department = null,
        public readonly ?string $firstName = null,
        public readonly ?string $lastName = null,
        public readonly ?string $sortBy = null,
        public readonly string $sortDirection = 'asc',
    ) {
        if (!PayrollSort::isValid($this->sortBy)) {
            throw new \InvalidArgumentException(sprintf(
                'Invalid sortBy value "%s". Allowed: %s',
                (string) $this->sortBy,
                implode(', ', [
                    PayrollSort::NAME,
                    PayrollSort::SURNAME,
                    PayrollSort::DEPARTMENT,
                    PayrollSort::BASE,
                    PayrollSort::BONUS,
                    PayrollSort::BONUS_TYPE,
                    PayrollSort::TOTAL,
                ])
            ));
        }

        if (!in_array($this->sortDirection, ['asc', 'desc'], true)) {
            throw new \InvalidArgumentException('sortDirection must be "asc" or "desc".');
        }
    }
}
