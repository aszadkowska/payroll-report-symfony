<?php

declare(strict_types=1);

namespace App\Controller;

use App\Modules\Payroll\Application\Query\GetPayrollReportHandler;
use App\Modules\Payroll\Application\Query\GetPayrollReportQuery;
use App\Request\PayrollReportRequest;
use App\Resources\PayrollReportResourceFactory;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Exception\ValidationFailedException;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class PayrollReportController extends AbstractController
{
    #[Route('/api/v1/payroll', name: 'payroll_report', methods: ['GET'])]
    public function __invoke(
        Request $request,
        GetPayrollReportHandler $handler,
        PayrollReportResourceFactory $resourceFactory,
        ValidatorInterface $validator
    ): Response {
        $input = PayrollReportRequest::fromRequest($request);

        $violations = $validator->validate($input);
        if (\count($violations) > 0) {
            throw new ValidationFailedException($input, $violations);
        }

        $entries = $handler(new GetPayrollReportQuery(
            department: $input->department,
            firstName: $input->name,
            lastName: $input->surname,
            sortBy: $input->sortBy,
            sortDirection: $input->sortDirection,
        ));

        return $this->json($resourceFactory->fromEntries($entries));
    }
}
