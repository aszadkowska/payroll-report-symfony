<?php

declare(strict_types=1);

namespace App\Resources;

use App\Modules\Payroll\Domain\PayrollEntry;

final class PayrollReportResourceFactory
{
    /**
     * @param PayrollEntry[] $entries
     */
    public function fromEntries(array $entries): array
    {
        return array_map(
            fn (PayrollEntry $entry) => [
                'name' => $entry->firstName(),
                'surname' => $entry->lastName(),
                'department' => $entry->departmentName(),
                'base' => $entry->baseSalary()->toDecimalString(),
                'bonus' => $entry->bonusAmount()->toDecimalString(),
                'bonus_type' => $entry->bonusType()->value,
                'total' => $entry->totalSalary()->toDecimalString(),
            ],
            $entries
        );
    }
}
