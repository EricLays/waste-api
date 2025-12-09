<?php

namespace App\Services;

use App\Repositories\Contracts\ReportRepository;

class ReportService
{
    public function __construct(private ReportRepository $repo) {}

    public function wasteSummary(): array { return $this->repo->wasteSummary(); }
    public function paymentSummary(): array { return $this->repo->paymentSummary(); }
    public function householdHistory(string $householdId): array { return $this->repo->householdHistory($householdId); }
}
