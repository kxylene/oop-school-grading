<?php
namespace App\Domain\Reports;
interface ReportGeneratorInterface
{
    public function generate(array $filters = []): array;
}
