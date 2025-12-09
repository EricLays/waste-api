<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HouseholdStoreRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'owner_name' => ['required','string'],
            'address'    => ['required','string'],
            'block'      => ['nullable','string'],
            'no'         => ['nullable','string'],
        ];
    }
}
