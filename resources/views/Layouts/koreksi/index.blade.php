@extends('layouts.app')
@section('title', 'Koreksi Esai')

@section('content')
<h2>Daftar Jawaban Esai</h2>

<form method="GET" class="filter">
    <select name="id_kuis">
        <option value="">Semua Kuis</option>
        @foreach ($kuis as $k)
            <option value="{{ $k->id_kuis }}" @selected(request('id_kuis') == $k->id_kuis)>
                {{ $k->judul_kuis }} ({{ $k->jumlah_esai }} esai)
            </option>
        @endforeach
    </select>
    <select name="status">
        <option value="">Semua</option>
        <option value="belum" @selected(request('status') === 'belum')>Belum Dikoreksi</option>
    </select>
    <button>Filter</button>
</form>

@forelse ($jawaban as $j)
    <div class="card">
        <header>
            <strong>{{ $j->siswa->nama }}</strong>
            · {{ $j->soal->kuis->judul_kuis }}
            · Bobot: {{ $j->soal->bobot_nilai }}
        </header>
        <p class="question">{{ $j->soal->pertanyaan }}</p>
        <blockquote>{{ $j->jawaban_open }}</blockquote>

        @if ($j->skor_didapat === null)
            <form method="POST" action="{{ route('pengajar.koreksi.store', $j->id_jawaban) }}">
                @csrf
                <label>Skor (0–{{ $j->soal->bobot_nilai }})
                    <input type="number" name="skor" step="0.01" min="0" max="{{ $j->soal->bobot_nilai }}" required>
                </label>
                <label>Catatan
                    <textarea name="catatan" rows="2"></textarea>
                </label>
                <button type="submit">Simpan Skor</button>
            </form>
        @else
            <p class="scored">Skor: <strong>{{ $j->skor_didapat }}</strong> / {{ $j->soal->bobot_nilai }}</p>
            @if ($j->catatan_pengajar)
                <p class="notes">Catatan: {{ $j->catatan_pengajar }}</p>
            @endif
            <form method="POST" action="{{ route('pengajar.koreksi.store', $j->id_jawaban) }}">
                @csrf
                <input type="number" name="skor" step="0.01" value="{{ $j->skor_didapat }}"
                       min="0" max="{{ $j->soal->bobot_nilai }}" required>
                <textarea name="catatan" rows="2">{{ $j->catatan_pengajar }}</textarea>
                <button type="submit">Ubah Skor</button>
            </form>
        @endif
    </div>
@empty
    <p>Tidak ada jawaban esai yang perlu dikoreksi.</p>
@endforelse

{{ $jawaban->links() }}
@endsection