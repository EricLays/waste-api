<?php // HouseholdRepository.php
namespace App\Repositories\Contracts;

use App\Models\Household;
use Illuminate\Contracts\Pagination\Paginator;

interface HouseholdRepository
{
    public function create(array $data): Household;
    public function update(string $id, array $data): Household;
    public function delete(string $id): void;
    public function find(string $id): ?Household;
    public function paginate(array $filters): Paginator;
}
