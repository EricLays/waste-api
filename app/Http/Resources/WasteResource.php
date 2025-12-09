<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class WasteResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'           => (string) $this->_id,
            'household_id' => $this->household_id,
            'type'         => $this->type,
            'status'       => $this->status,
            'pickup_date'  => optional($this->pickup_date)->toISOString(),
            'safety_check' => $this->safety_check,
            'created_at'   => optional($this->created_at)->toISOString(),
            'updated_at'   => optional($this->updated_at)->toISOString(),
        ];
    }
}
