<?php

namespace App\Modules\HR\Infrastructure\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'employees')]
class EmployeeRecord
{
    #[ORM\Id]
    #[ORM\Column(type: 'string', length: 36)]
    private string $id;

    #[ORM\Column(name: 'first_name', type: 'string', length: 100)]
    private string $firstName;

    #[ORM\Column(name: 'last_name', type: 'string', length: 100)]
    private string $lastName;

    #[ORM\ManyToOne(targetEntity: DepartmentRecord::class)]
    #[ORM\JoinColumn(name: 'department_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private DepartmentRecord $department;

    #[ORM\Column(name: 'hire_date', type: 'date_immutable')]
    private \DateTimeImmutable $hireDate;

    #[ORM\Column(name: 'base_salary_amount', type: 'integer')]
    private int $baseSalaryAmount;

    #[ORM\Column(name: 'base_salary_currency', type: 'string', length: 3)]
    private string $baseSalaryCurrency;

    public function getId(): string
    {
        return $this->id;
    }
    public function getFirstName(): string
    {
        return $this->firstName;
    }
    public function getLastName(): string
    {
        return $this->lastName;
    }
    public function getDepartment(): DepartmentRecord
    {
        return $this->department;
    }
    public function getHireDate(): \DateTimeImmutable
    {
        return $this->hireDate;
    }
    public function getBaseSalaryAmount(): int
    {
        return $this->baseSalaryAmount;
    }
    public function getBaseSalaryCurrency(): string
    {
        return $this->baseSalaryCurrency;
    }
}
