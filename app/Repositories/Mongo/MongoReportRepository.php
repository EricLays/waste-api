<?php // MongoReportRepository.php
namespace App\Repositories\Mongo;

use App\Repositories\Contracts\ReportRepository;

class MongoReportRepository implements ReportRepository
{
    public function wasteSummary(): array
    {
        $pipeline = [
            ['$group' => ['_id' => ['type' => '$type', 'status' => '$status'], 'count' => ['$sum' => 1]]],
            ['$sort' => ['_id.type' => 1, '_id.status' => 1]],
        ];
        return \DB::connection('mongodb')->collection('wastes')->raw(fn($c) => $c->aggregate($pipeline))->toArray();
    }

    public function paymentSummary(): array
    {
        $pipeline = [
            ['$group' => ['_id' => '$status', 'count' => ['$sum' => 1], 'total' => ['$sum' => '$amount']]],
            ['$group' => ['_id' => null, 'by_status' => ['$push' => ['status' => '$_id', 'count' => '$count', 'total' => '$total']], 'total_revenue' => ['$sum' => '$total']]],
        ];
        return \DB::connection('mongodb')->collection('payments')->raw(fn($c) => $c->aggregate($pipeline))->toArray();
    }

    public function householdHistory(string $householdId): array
    {
        return [
            'pickups' => \DB::connection('mongodb')->collection('wastes')->where('household_id', $householdId)->orderBy('created_at','desc')->get()->toArray(),
            'payments' => \DB::connection('mongodb')->collection('payments')->where('household_id', $householdId)->orderBy('payment_date','desc')->get()->toArray(),
        ];
    }
}
