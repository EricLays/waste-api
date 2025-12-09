<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PickupScheduleRequest extends FormRequest
{
    public function rules(): array
    {
        return ['pickup_date' => ['required','date']];
    }
}
