<?php

namespace App\Modules\HR\Infrastructure\Doctrine;

use App\Modules\HR\Domain\Department;
use App\Modules\HR\Domain\Repository\DepartmentRepository;
use App\Modules\HR\Infrastructure\DepartmentFactory;
use App\Modules\HR\Infrastructure\Doctrine\Entity\DepartmentRecord;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

final class DepartmentDoctrineRepository extends ServiceEntityRepository implements DepartmentRepository
{
    public function __construct(
        ManagerRegistry $registry,
        private readonly DepartmentFactory $departmentFactory,
    ) {
        parent::__construct($registry, DepartmentRecord::class);
    }

    public function ofId(string $id): ?Department
    {
        /** @var DepartmentRecord|null $record */
        $record = $this->find($id);

        if (!$record) {
            return null;
        }

        return $this->departmentFactory->fromRecord($record);
    }

    public function ofName(string $name): ?Department
    {
        /** @var DepartmentRecord|null $record */
        $record = $this->findOneBy(['name' => $name]);

        if (!$record) {
            return null;
        }

        return $this->departmentFactory->fromRecord($record);
    }

    /**
     * @return Department[]
     */
    public function all(): array
    {
        /** @var DepartmentRecord[] $records */
        $records = $this->findAll();

        return array_map(
            fn (DepartmentRecord $record) => $this->departmentFactory->fromRecord($record),
            $records
        );
    }
}
