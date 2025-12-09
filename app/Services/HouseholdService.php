<?php

namespace App\Services;

use App\Repositories\Contracts\HouseholdRepository;
use App\Models\Household;

class HouseholdService
{
    public function __construct(private HouseholdRepository $repo) {}

    public function create(array $data): Household { return $repo->create($data); }
    public function update(string $id, array $data): Household { return $this->repo->update($id, $data); }
    public function delete(string $id): void { $this->repo->delete($id); }
    public function find(string $id): ?Household { return $this->repo->find($id); }
    public function list(array $filters) { return $this->repo->paginate($filters); }
}
