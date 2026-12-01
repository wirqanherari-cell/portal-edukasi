<?php

namespace App\Http\Requests\Pengajar;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SoalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pertanyaan' => ['required', 'string'],
            'jenis_soal' => ['required', Rule::in(['PG', 'Esai'])],
            'bobot_nilai' => ['required', 'numeric', 'min:0.5', 'max:100'],

            // jika PG: wajib ≥2 opsi dan harus ada 'benar' yang valid
            'opsi' => ['required_if:jenis_soal,PG', 'array', 'min:2'],
            'opsi.*.teks' => ['required_if:jenis_soal,PG', 'string', 'max:500'],
            'benar' => ['required_if:jenis_soal,PG', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'opsi.min' => 'Soal PG minimal memiliki 2 opsi jawaban.',
            'benar.required' => 'Tandai salah satu opsi sebagai jawaban benar.',
        ];
    }
}
