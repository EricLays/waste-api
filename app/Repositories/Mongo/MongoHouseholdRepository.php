<?php // MongoHouseholdRepository.php
namespace App\Repositories\Mongo;

use App\Models\Household;
use App\Repositories\Contracts\HouseholdRepository;
use Illuminate\Contracts\Pagination\Paginator;

class MongoHouseholdRepository implements HouseholdRepository
{
    public function create(array $data): Household { return Household::create($data); }

    public function update(string $id, array $data): Household
    {
        $h = Household::findOrFail($id); $h->update($data); return $h;
    }

    public function delete(string $id): void { Household::findOrFail($id)->delete(); }

    public function find(string $id): ?Household { return Household::find($id); }

    public function paginate(array $filters): Paginator
    {
        $q = Household::query();
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $q->where(function($w) use ($search) {
                $w->where('owner_name', 'like', "%$search%")
                  ->orWhere('address', 'like', "%$search%");
            });
        }
        if (!empty($filters['block'])) $q->where('block', $filters['block']);
        if (!empty($filters['no']))    $q->where('no', $filters['no']);
        return $q->orderBy('_id', 'desc')->paginate($filters['per_page'] ?? 15);
    }
}
