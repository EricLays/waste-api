<?php

namespace App\Models;

class WasteOrganic extends Waste
{
    protected $attributes = ['type' => 'organic'];

    public function getTariff(): int
    {
        return 50000;
    }
}
