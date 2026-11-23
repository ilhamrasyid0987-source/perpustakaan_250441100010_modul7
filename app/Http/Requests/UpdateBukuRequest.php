<?php

namespace App\Http\Requests;

class UpdateBukuRequest extends StoreBukuRequest
{
    public function rules(): array
    {
        return array_map(
            fn (string $rules) => 'sometimes|'.$rules,
            parent::rules(),
        );
    }
}
