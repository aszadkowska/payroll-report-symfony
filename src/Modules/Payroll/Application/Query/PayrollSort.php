<?php

declare(strict_types=1);

namespace App\Modules\Payroll\Application\Query;

final class PayrollSort
{
    public const NAME = 'name';
    public const SURNAME = 'surname';
    public const DEPARTMENT = 'department';
    public const BASE = 'base';
    public const BONUS = 'bonus';
    public const BONUS_TYPE = 'bonus_type';
    public const TOTAL = 'total';

    public const DEFAULT = self::SURNAME;

    public const ALL = [
        self::NAME,
        self::SURNAME,
        self::DEPARTMENT,
        self::BASE,
        self::BONUS,
        self::BONUS_TYPE,
        self::TOTAL,
    ];

    public static function isValid(?string $value): bool
    {
        if ($value === null) {
            return true;
        }

        return in_array($value, [
            self::NAME,
            self::SURNAME,
            self::DEPARTMENT,
            self::BASE,
            self::BONUS,
            self::BONUS_TYPE,
            self::TOTAL,
        ], true);
    }
}
