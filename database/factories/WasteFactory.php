<?php

namespace App\database\factories;

use App\Models\{Waste, WasteOrganic, WastePlastic, WastePaper, WasteElectronic};

class WasteFactory
{
    public static function make(array $attributes): Waste
    {
        $map = [
            'organic'    => WasteOrganic::class,
            'plastic'    => WastePlastic::class,
            'paper'      => WastePaper::class,
            'electronic' => WasteElectronic::class,
        ];

        $class = $map[$attributes['type']] ?? Waste::class;
        /** @var Waste $model */
        $model = new $class();
        $model->fill($attributes);
        return $model;
    }

    public static function hydrateFromDocument(array $doc): Waste
    {
        return self::make($doc)->forceFill(['_id' => $doc['_id']]);
    }
}
