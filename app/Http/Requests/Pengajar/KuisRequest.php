<?php

namespace App\Http\Requests\Pengajar;

use App\Models\Kuis;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KuisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul_kuis' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'kategori' => ['required', Rule::in(array_keys(Kuis::KATEGORI))],
            'tingkat' => ['required', Rule::in(Kuis::TINGKAT)],
            'durasi_menit' => ['required', 'integer', 'min:1', 'max:180'],
            'icon' => ['nullable', 'string', 'max:20'],
        ];
    }
}
