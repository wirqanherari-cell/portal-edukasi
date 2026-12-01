<?php

namespace App\Http\Requests\Pengajar;

use Illuminate\Foundation\Http\FormRequest;

class OpsiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'teks_opsi' => ['required', 'string', 'max:500'],
            'is_benar' => ['nullable', 'boolean'],
        ];
    }
}
