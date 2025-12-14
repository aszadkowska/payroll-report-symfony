<?php

declare(strict_types=1);

namespace App\Modules\Payroll;

use App\Modules\Payroll\Application\Query\GetPayrollReportHandler;
use App\Modules\Payroll\Application\Query\GetPayrollReportQuery;
use App\Modules\Payroll\Application\Query\PayrollSort;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\Table;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:payroll:report',
    description: 'Generates payroll report for the current month'
)]
final class PayrollReportCommand extends Command
{
    public function __construct(
        private readonly GetPayrollReportHandler $handler,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('department', null, InputOption::VALUE_OPTIONAL, 'Filter by department name')
            ->addOption('name', null, InputOption::VALUE_OPTIONAL, 'Filter by first name')
            ->addOption('surname', null, InputOption::VALUE_OPTIONAL, 'Filter by last name')
            ->addOption('sort-by', null, InputOption::VALUE_OPTIONAL, 'Sort by column', PayrollSort::SURNAME)
            ->addOption('sort-dir', null, InputOption::VALUE_OPTIONAL, 'Sort direction (asc|desc)', 'asc');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $department = $this->nullIfEmpty($input->getOption('department'));
        $name = $this->nullIfEmpty($input->getOption('name'));
        $surname = $this->nullIfEmpty($input->getOption('surname'));
        $sortBy = $this->nullIfEmpty($input->getOption('sort-by'));
        $sortDir = strtolower((string) $input->getOption('sort-dir'));

        if (!in_array($sortDir, ['asc', 'desc'], true)) {
            $sortDir = 'asc';
        }

        $query = new GetPayrollReportQuery(
            department: $department,
            firstName: $name,
            lastName: $surname,
            sortBy: $sortBy,
            sortDirection: $sortDir,
        );

        $entries = ($this->handler)($query);

        if (empty($entries)) {
            $output->writeln('<info>No payroll entries found for given filters.</info>');

            return Command::SUCCESS;
        }

        $table = new Table($output);
        $table->setHeaders([
            'Name',
            'Surname',
            'Department',
            'Base',
            'Bonus',
            'Bonus type',
            'Total',
        ]);

        foreach ($entries as $entry) {
            $table->addRow([
                $entry->firstName(),
                $entry->lastName(),
                $entry->departmentName(),
                $entry->baseSalary()->toDecimalString(),
                $entry->bonusAmount()->toDecimalString(),
                $entry->bonusType()->value,
                $entry->totalSalary()->toDecimalString(),
            ]);
        }


        $table->render();

        return Command::SUCCESS;
    }

    private function nullIfEmpty(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }
}
