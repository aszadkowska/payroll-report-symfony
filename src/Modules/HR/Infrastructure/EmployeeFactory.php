<?php

namespace App\Modules\HR\Infrastructure;

use App\Modules\HR\Domain\Employee as DomainEmployee;
use App\Modules\HR\Infrastructure\Doctrine\Entity\EmployeeRecord;
use App\Shared\Domain\ValueObject\Money;
use App\Shared\Domain\ValueObject\Uuid;

final class EmployeeFactory
{
    public function __construct(
        private DepartmentFactory $departmentFactory
    ) {
    }

    public function fromRecord(EmployeeRecord $record): DomainEmployee
    {
        $department = $this->departmentFactory->fromRecord($record->getDepartment());

        return new DomainEmployee(
            Uuid::fromString($record->getId()),
            $record->getFirstName(),
            $record->getLastName(),
            $department,
            $record->getHireDate(),
            Money::fromMinor(
                $record->getBaseSalaryAmount(),
                $record->getBaseSalaryCurrency()
            )
        );
    }
}
