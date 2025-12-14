<?php

namespace App\Modules\HR\Infrastructure;

use App\Modules\HR\Domain\BonusPolicy\BonusPolicy;
use App\Modules\HR\Domain\BonusPolicy\FixedPerYearBonusPolicy;
use App\Modules\HR\Domain\BonusPolicy\PercentagePerYearBonusPolicy;
use App\Modules\HR\Domain\Department as DomainDepartment;
use App\Modules\HR\Infrastructure\Doctrine\Entity\DepartmentRecord;
use App\Shared\Domain\ValueObject\Money;
use App\Shared\Domain\ValueObject\Percentage;
use App\Shared\Domain\ValueObject\Uuid;

final class DepartmentFactory
{
    public function fromRecord(DepartmentRecord $record): DomainDepartment
    {
        $bonusPolicy = $this->buildBonusPolicyFromRecord($record);

        return new DomainDepartment(
            Uuid::fromString($record->getId()),
            $record->getName(),
            $bonusPolicy
        );
    }

    private function buildBonusPolicyFromRecord(DepartmentRecord $record): BonusPolicy
    {
        $yearsLimit = $record->getYearsLimit();

        return match ($record->getBonusType()) {
            'fixed' => $this->fixedPolicy($record, $yearsLimit),
            'percentage' => $this->percentagePolicy($record, $yearsLimit),
            default => throw new InvalidDepartmentBonusConfiguration(
                sprintf('Unsupported bonus type "%s" for department %s', $record->getBonusType(), $record->getId())
            ),
        };
    }

    private function fixedPolicy(DepartmentRecord $record, ?int $yearsLimit): BonusPolicy
    {
        $amount = $record->getFixedAmountPerYear();
        if ($amount === null) {
            throw new InvalidDepartmentBonusConfiguration(
                sprintf('Department %s has fixed bonus type but fixed_amount_per_year is NULL', $record->getId())
            );
        }

        return new FixedPerYearBonusPolicy(
            Money::fromMinor($amount, $record->getCurrency()),
            $yearsLimit
        );
    }

    private function percentagePolicy(DepartmentRecord $record, ?int $yearsLimit): BonusPolicy
    {
        $bps = $record->getPercentagePerYearBps();
        if ($bps === null) {
            throw new InvalidDepartmentBonusConfiguration(
                sprintf('Department %s has percentage bonus type but percentage_per_year_bps is NULL', $record->getId())
            );
        }

        return new PercentagePerYearBonusPolicy(
            Percentage::fromBps($bps),
            $yearsLimit
        );
    }
}
