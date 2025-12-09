<?php

namespace App\Models;

class WastePlastic extends Waste
{
    protected $attributes = ['type' => 'plastic'];

    public function getTariff(): int
    {
        return 50000;
    }
}
