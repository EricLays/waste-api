<?php // WasteRepository.php
namespace App\Repositories\Contracts;

use App\Models\Waste;
use Illuminate\Contracts\Pagination\Paginator;

interface WasteRepository
{
    public function create(array $data): Waste;
    public function find(string $id): ?Waste;
    public function save(Waste $waste): Waste;
    public function paginate(array $filters): Paginator;
    public function pendingOrganicOlderThanDays(int $days): array;
}
