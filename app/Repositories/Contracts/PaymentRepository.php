<?php // PaymentRepository.php
namespace App\Repositories\Contracts;

use App\Models\Payment;
use Illuminate\Contracts\Pagination\Paginator;

interface PaymentRepository
{
    public function create(array $data): Payment;
    public function confirm(string $id): Payment;
    public function find(string $id): ?Payment;
    public function paginate(array $filters): Paginator;
    public function hasUnpaid(string $householdId): bool;
    public function totalByStatus(): array; // For reports
}
