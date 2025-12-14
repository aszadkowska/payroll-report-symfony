<?php

declare(strict_types=1);

namespace App\Request;

use App\Modules\Payroll\Application\Query\PayrollSort;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Validator\Constraints as Assert;

final class PayrollReportRequest
{
    #[Assert\Length(max: 100)]
    public ?string $department = null;

    #[Assert\Length(max: 100)]
    public ?string $name = null;

    #[Assert\Length(max: 100)]
    public ?string $surname = null;

    #[Assert\Choice(choices: PayrollSort::ALL, message: 'Invalid sort_by value.')]
    public ?string $sortBy = null;

    #[Assert\Choice(choices: ['asc', 'desc'])]
    public string $sortDirection = 'asc';

    public static function fromRequest(Request $request): self
    {
        $self = new self();

        $self->department = self::normalizeString($request->query->getString('department', ''));
        $self->name = self::normalizeString($request->query->getString('name', ''));
        $self->surname = self::normalizeString($request->query->getString('surname', ''));
        $self->sortBy = self::normalizeString($request->query->getString('sort_by', ''));
        $self->sortDirection = strtolower(trim($request->query->getString('sort_dir', 'asc')));

        return $self;
    }

    private static function normalizeString(string $value): ?string
    {
        $trimmed = trim($value);
        return $trimmed === '' ? null : $trimmed;
    }
}
