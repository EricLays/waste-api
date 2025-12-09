<?php

namespace App\Models;

use Illuminate\Validation\ValidationException;
use MongoDB\Laravel\Eloquent\Model;

class WasteElectronic extends Waste
{
    protected $attributes = ['type' => 'electronic'];

    public function schedule(\Carbon\Carbon $date): void
    {
        if (!$this->safety_check) {
            throw ValidationException::withMessages(['safety_check' => 'Safety check required before scheduling electronic waste.']);
        }
        parent::schedule($date);
    }

    public function getTariff(): int
    {
        return 100000;
    }
}
