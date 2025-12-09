<?php

namespace App\Services;

use App\Factories\WasteFactory;
use App\Models\Waste;
use App\Repositories\Contracts\WasteRepository;
use Illuminate\Validation\ValidationException;

class WasteService
{
    public function __construct(
        private WasteRepository $wastes,
        private PaymentService $payments
    ) {}

    // Business rule: cannot create pickup if any unpaid payment
    public function createPickup(array $data): Waste
    {
        if ($this->payments->hasUnpaid($data['household_id'])) {
            throw ValidationException::withMessages(['household' => 'Unpaid payment exists; cannot create new pickup.']);
        }
        // type is required by brief
        return $this->wastes->create($data);
    }

    public function schedule(string $id, \Carbon\Carbon $date): Waste
    {
        $waste = $this->mustFind($id);
        $waste->schedule($date); // polymorphic
        return $this->wastes->save($waste);
    }

    public function complete(string $id): Waste
    {
        $waste = $this->mustFind($id);
        $waste->complete(); // polymorphic
        $this->wastes->save($waste);

        // Auto-generate payment after completion
        $this->payments->generateForPickup($waste);
        return $waste;
    }

    public function cancel(string $id): Waste
    {
        $waste = $this->mustFind($id);
        $waste->cancel();
        return $this->wastes->save($waste);
    }

    public function list(array $filters) { return $this->wastes->paginate($filters); }

    private function mustFind(string $id): Waste
    {
        $w = $this->wastes->find($id);
        if (!$w) throw ValidationException::withMessages(['id' => 'Pickup not found.']);
        return $w;
    }

    public function autoCancelOrganicPendingOlderThan3Days(): int
    {
        $stale = $this->wastes->pendingOrganicOlderThanDays(3);
        foreach ($stale as $w) { $w->cancel(); $this->wastes->save($w); }
        return count($stale);
    }
}
