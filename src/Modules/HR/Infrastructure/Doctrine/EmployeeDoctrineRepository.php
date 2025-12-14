<?php

namespace App\Modules\HR\Infrastructure\Doctrine;

use App\Modules\HR\Domain\Employee;
use App\Modules\HR\Domain\Repository\EmployeeReadRepository;
use App\Modules\HR\Infrastructure\Doctrine\Entity\EmployeeRecord;
use App\Modules\HR\Infrastructure\EmployeeFactory;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

final class EmployeeDoctrineRepository extends ServiceEntityRepository implements EmployeeReadRepository
{
    public function __construct(
        ManagerRegistry $registry,
        private EmployeeFactory $employeeFactory
    ) {
        parent::__construct($registry, EmployeeRecord::class);
    }

    public function ofId(string $id): ?Employee
    {
        /** @var EmployeeRecord|null $record */
        $record = $this->find($id);

        if (!$record) {
            return null;
        }

        return $this->employeeFactory->fromRecord($record);
    }

    /**
     * @return Employee[]
     */
    public function search(
        ?string $department,
        ?string $firstName,
        ?string $lastName,
    ): array {
        $qb = $this->createQueryBuilder('e')
            ->join('e.department', 'd')
            ->addSelect('d');

        if ($department) {
            $qb->andWhere('d.name = :dep')->setParameter('dep', $department);
        }

        if ($firstName) {
            $qb->andWhere('e.firstName LIKE :first')
                ->setParameter('first', $firstName . '%');
        }

        if ($lastName) {
            $qb->andWhere('e.lastName LIKE :last')
                ->setParameter('last', $lastName . '%');
        }

        /** @var EmployeeRecord[] $records */
        $records = $qb->getQuery()->getResult();

        return array_map(
            fn (EmployeeRecord $record) => $this->employeeFactory->fromRecord($record),
            $records
        );
    }
}
