<?php

namespace App\Modules\HR\Infrastructure\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'departments')]
class DepartmentRecord
{
    #[ORM\Id]
    #[ORM\Column(type: 'string', length: 36)]
    private string $id;

    #[ORM\Column(type: 'string', length: 255, unique: true)]
    private string $name;

    #[ORM\Column(name: 'bonus_type', type: 'string', length: 20)]
    private string $bonusType;

    #[ORM\Column(name: 'fixed_amount_per_year', type: 'integer', nullable: true)]
    private ?int $fixedAmountPerYear = null;

    #[ORM\Column(name: 'percentage_per_year_bps', type: 'integer', nullable: true)]
    private ?int $percentagePerYearBps = null;

    #[ORM\Column(name: 'years_limit', type: 'integer', nullable: true)]
    private ?int $yearsLimit = null;

    #[ORM\Column(name: 'currency', type: 'string', length: 3, options: ['default' => 'PLN'])]
    private string $currency = 'PLN';

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getBonusType(): string
    {
        return $this->bonusType;
    }

    public function getFixedAmountPerYear(): ?int
    {
        return $this->fixedAmountPerYear;
    }

    public function getPercentagePerYearBps(): ?int
    {
        return $this->percentagePerYearBps;
    }

    public function getYearsLimit(): ?int
    {
        return $this->yearsLimit;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }
}
