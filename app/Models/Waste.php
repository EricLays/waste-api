<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

abstract class Waste extends BaseModel
{
    protected $collection = 'wastes';

    protected $fillable = [
        'household_id', 'type', 'status', 'pickup_date', 'safety_check',
    ];

    protected $casts = [
        'pickup_date' => 'datetime',
        'safety_check' => 'boolean',
    ];

    // Polymorphic methods
    public function schedule(Carbon $date): void
    {
        if ($this->status !== 'pending') {
            throw ValidationException::withMessages(['status' => 'Only pending pickups can be scheduled.']);
        }
        $this->pickup_date = $date;
        $this->status = 'scheduled';
        $this->save();
    }

    public function complete(): void
    {
        if (!in_array($this->status, ['scheduled', 'pending'])) {
            throw ValidationException::withMessages(['status' => 'Only scheduled/pending pickups can be completed.']);
        }
        $this->status = 'completed';
        $this->save();
    }

    public function cancel(): void
    {
        $this->status = 'canceled';
        $this->save();
    }

    abstract public function getTariff(): int; // 50000 or 100000
}
