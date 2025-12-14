<?php

namespace App\Tests\Unit\Shared;

use App\Shared\Domain\ValueObject\YearsWorked;
use PHPUnit\Framework\TestCase;

final class YearsWorkedTest extends TestCase
{
    public function test_calculates_full_years_between_dates(): void
    {
        $from = new \DateTimeImmutable('2005-01-01');
        $to = new \DateTimeImmutable('2020-01-01');

        $yearsWorked = YearsWorked::between($from, $to);

        $this->assertSame(15, $yearsWorked->value());
    }

    public function test_zero_years_if_same_date(): void
    {
        $date = new \DateTimeImmutable('2020-01-01');

        $yearsWorked = YearsWorked::between($date, $date);

        $this->assertSame(0, $yearsWorked->value());
    }

    public function test_zero_years_if_less_than_full_year(): void
    {
        $from = new \DateTimeImmutable('2020-01-02');
        $to = new \DateTimeImmutable('2020-12-31');

        $yearsWorked = YearsWorked::between($from, $to);

        $this->assertSame(0, $yearsWorked->value());
    }
}
