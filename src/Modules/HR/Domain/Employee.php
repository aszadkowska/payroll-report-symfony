<?php

namespace App\Modules\HR\Domain;

use App\Shared\Domain\ValueObject\Money;
use App\Shared\Domain\ValueObject\Uuid;

final class Employee
{
    public function __construct(
        private Uuid $id,
        private string $firstName,
        private string $lastName,
        private Department $department,
        private \DateTimeImmutable $hireDate,
        private Money $baseSalary
    ) {
    }

    public function id(): Uuid
    {
        return $this->id;
    }

    public function firstName(): string
    {
        return $this->firstName;
    }

    public function lastName(): string
    {
        return $this->lastName;
    }

    public function department(): Department
    {
        return $this->department;
    }

    public function hireDate(): \DateTimeImmutable
    {
        return $this->hireDate;
    }

    public function baseSalary(): Money
    {
        return $this->baseSalary;
    }
}
