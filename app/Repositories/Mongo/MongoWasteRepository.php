<?php // MongoWasteRepository.php
namespace App\Repositories\Mongo;

use App\Factories\WasteFactory;
use App\Models\Waste;
use App\Repositories\Contracts\WasteRepository;
use Illuminate\Contracts\Pagination\Paginator;

class MongoWasteRepository implements WasteRepository
{
    public function create(array $data): Waste
    {
        $model = WasteFactory::make($data);
        $model->status = $data['status'] ?? 'pending';
        $model->save();
        return $model;
    }

    public function find(string $id): ?Waste
    {
        $doc = \DB::connection('mongodb')->collection('wastes')->where('_id', $id)->first();
        return $doc ? WasteFactory::hydrateFromDocument($doc) : null;
    }

    public function save(Waste $waste): Waste { $waste->save(); return $waste; }

    public function paginate(array $filters): Paginator
    {
        $q = \DB::connection('mongodb')->collection('wastes');
        foreach (['status','type','household_id'] as $f) {
            if (!empty($filters[$f])) $q->where($f, $filters[$f]);
        }
        $paginator = $q->orderBy('_id','desc')->paginate($filters['per_page'] ?? 15);
        // map docs -> subclass instances
        $paginator->setCollection($paginator->getCollection()->map(fn($doc) => WasteFactory::hydrateFromDocument($doc)));
        return $paginator;
    }

    public function pendingOrganicOlderThanDays(int $days): array
    {
        $date = now()->subDays($days);
        return \DB::connection('mongodb')->collection('wastes')
            ->where('type','organic')
            ->where('status','pending')
            ->where('created_at','<', $date)
            ->get()
            ->map(fn($doc) => WasteFactory::hydrateFromDocument($doc))
            ->all();
    }
}
