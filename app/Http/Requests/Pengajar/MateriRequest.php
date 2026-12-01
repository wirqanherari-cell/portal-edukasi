<?php

namespace App\Http\Requests\Pengajar;

use App\Models\Kuis;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MateriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string', 'max:1000'],
            'kategori' => ['required', Rule::in(array_keys(Kuis::KATEGORI))],
            'isi' => ['required', 'string'],
            'durasi_baca' => ['required', 'integer', 'min:1', 'max:120'],
            'icon' => ['nullable', 'string', 'max:20'],
            'file_materi' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx', 'max:5120'],
        ];
    }
}
