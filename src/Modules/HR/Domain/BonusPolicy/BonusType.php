<?php

declare(strict_types=1);

namespace App\Modules\HR\Domain\BonusPolicy;

enum BonusType: string
{
    case Fixed = 'fixed';
    case Percentage = 'percentage';
}
