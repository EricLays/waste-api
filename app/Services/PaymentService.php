<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Waste;
use App\Repositories\Contracts\PaymentRepository;

class PaymentService
{
    public function __construct(private PaymentRepository $repo) {}

    public function create(array $data): Payment { return $this->repo->create($data); }

    public function confirm(string $id): Payment { return $this->repo->confirm($id); }

    public function generateForPickup(Waste $waste): Payment
    {
        return $this->repo->create([
            'household_id' => $waste->household_id,
            'amount'       => $waste->getTariff(), // 50k/100k per type
            'status'       => 'pending',
        ]);
    }

    public function hasUnpaid(string $householdId): bool
    {
        return $this->repo->hasUnpaid($householdId);
    }
}
