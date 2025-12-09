<?php // MongoPaymentRepository.php
namespace App\Repositories\Mongo;

use App\Models\Payment;
use App\Repositories\Contracts\PaymentRepository;
use Illuminate\Contracts\Pagination\Paginator;

class MongoPaymentRepository implements PaymentRepository
{
    public function create(array $data): Payment { return Payment::create($data); }

    public function confirm(string $id): Payment
    {
        $p = Payment::findOrFail($id);
        $p->status = 'paid'; $p->payment_date = now(); $p->save();
        return $p;
    }

    public function find(string $id): ?Payment { return Payment::find($id); }

    public function paginate(array $filters): Paginator
    {
        $q = Payment::query();
        foreach (['status','household_id'] as $f) if (!empty($filters[$f])) $q->where($f, $filters[$f]);
        if (!empty($filters['from'])) $q->where('payment_date','>=', $filters['from']);
        if (!empty($filters['to']))   $q->where('payment_date','<=', $filters['to']);
        return $q->orderBy('payment_date','desc')->paginate($filters['per_page'] ?? 15);
    }

    public function hasUnpaid(string $householdId): bool
    {
        return Payment::where('household_id', $householdId)->where('status','pending')->exists();
    }

    public function totalByStatus(): array
    {
        return \DB::connection('mongodb')->collection('payments')->raw(function($collection) {
            return $collection->aggregate([
                ['$group' => ['_id' => '$status', 'total_amount' => ['$sum' => '$amount'], 'count' => ['$sum' => 1]]],
            ]);
        })->toArray();
    }
}
