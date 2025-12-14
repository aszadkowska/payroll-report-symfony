<?php

namespace App\Modules\HR\Domain;

use App\Modules\HR\Domain\BonusPolicy\BonusPolicy;
use App\Shared\Domain\ValueObject\Uuid;

final class Department
{
    public function __construct(
        private Uuid $id,
        private string $name,
        private BonusPolicy $bonusPolicy
    ) {
    }

    public function id(): Uuid
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function bonusPolicy(): BonusPolicy
    {
        return $this->bonusPolicy;
    }
}
