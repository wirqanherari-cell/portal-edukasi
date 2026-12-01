@extends('layouts.app')
@section('title', $soal->exists ? 'Edit Soal' : 'Tambah Soal')

@section('content')
<h2>{{ $soal->exists ? 'Edit Soal' : 'Tambah Soal' }} — {{ $kuis->judul_kuis }}</h2>

<form method="POST"
      action="{{ $soal->exists
          ? route('pengajar.soal.update', $soal->id_soal)
          : route('pengajar.kuis.soal.store', $kuis->id_kuis) }}">
    @csrf
    @if ($soal->exists) @method('PUT') @endif

    <label>Pertanyaan
        <textarea name="pertanyaan" rows="3" required>{{ old('pertanyaan', $soal->pertanyaan) }}</textarea>
    </label>

    <label>Jenis Soal
        <select name="jenis_soal" id="jenis_soal" required>
            <option value="PG"   @selected(old('jenis_soal', $soal->jenis_soal) === 'PG')>Pilihan Ganda</option>
            <option value="Esai" @selected(old('jenis_soal', $soal->jenis_soal) === 'Esai')>Esai</option>
        </select>
    </label>

    <label>Bobot Nilai
        <input type="number" name="bobot_nilai" step="0.5" min="0.5"
               value="{{ old('bobot_nilai', $soal->bobot_nilai ?? 10) }}" required>
    </label>

    <fieldset id="opsi-wrapper">
        <legend>Opsi Jawaban</legend>
        @php
            $opsi = old('opsi', $soal->opsiJawaban->map(fn($o) => ['teks' => $o->teks_opsi])->all()
                    ?: [['teks' => ''], ['teks' => '']]);
            $benar = old('benar', $soal->opsiJawaban->search(fn($o) => $o->is_benar) ?: 0);
        @endphp
        @foreach ($opsi as $i => $o)
            <div class="opsi-row">
                <input type="radio" name="benar" value="{{ $i }}" @checked($benar == $i)>
                <input type="text" name="opsi[{{ $i }}][teks]"
                       value="{{ $o['teks'] }}" placeholder="Teks opsi {{ chr(65 + $i) }}">
            </div>
        @endforeach
        <button type="button" id="add-opsi">+ Opsi</button>
    </fieldset>

    <button type="submit">Simpan</button>
    <a href="{{ route('pengajar.kuis.show', $kuis->id_kuis) }}">Batal</a>
</form>

@push('scripts')
<script>
    const jenisSel   = document.getElementById('jenis_soal');
    const wrapper    = document.getElementById('opsi-wrapper');

    const toggle = () => {
        wrapper.style.display = jenisSel.value === 'PG' ? 'block' : 'none';
    };
    jenisSel.addEventListener('change', toggle);
    toggle();

    let idx = {{ count(old('opsi', $soal->opsiJawaban ? $soal->opsiJawaban->count() : 2)) }};
    document.getElementById('add-opsi')?.addEventListener('click', () => {
        const row = document.createElement('div');
        row.className = 'opsi-row';
        row.innerHTML = `
            <input type="radio" name="benar" value="${idx}">
            <input type="text" name="opsi[${idx}][teks]" placeholder="Teks opsi ${String.fromCharCode(65 + idx)}">
        `;
        wrapper.insertBefore(row, document.getElementById('add-opsi'));
        idx++;
    });
</script>
@endpush
@endsection