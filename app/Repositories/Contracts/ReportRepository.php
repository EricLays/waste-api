<?php // ReportRepository.php
namespace App\Repositories\Contracts;

interface ReportRepository
{
    public function wasteSummary(): array;
    public function paymentSummary(): array;
    public function householdHistory(string $householdId): array;
}
