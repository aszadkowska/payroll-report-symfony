<?php

namespace App\Modules\HR\Domain\Repository;

use App\Modules\HR\Domain\Department;

interface DepartmentRepository
{
    public function ofId(string $id): ?Department;

    public function ofName(string $name): ?Department;

    /**
     * @return Department[]
     */
    public function all(): array;
}
