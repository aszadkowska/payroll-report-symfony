<?php

namespace App\Modules\HR\Domain\Repository;

use App\Modules\HR\Domain\Employee;

interface EmployeeReadRepository
{
    public function search(
        ?string $department,
        ?string $firstName,
        ?string $lastName,
    ): array;

    public function ofId(string $id): ?Employee;
}
