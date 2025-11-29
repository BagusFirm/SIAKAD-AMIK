@extends('layouts.mahasiswa')

@section('content')
<div class="container mt-4">
    <h3>Form Pengajuan Surat</h3>

    <form action="{{ route('surat.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="jenis_surat" class="form-label">Jenis Surat</label>
            <select name="jenis_surat" id="jenis_surat" class="form-control" required>
                <option value="">-- Pilih --</option>
                <option value="Surat Keterangan Aktif Kuliah">Surat Keterangan Aktif Kuliah</option>
                <option value="Surat Penelitian">Surat Penelitian</option>
                <option value="Surat Magang / PKL">Surat Magang / PKL</option>
                <option value="Surat Bebas Perpustakaan">Surat Bebas Perpustakaan</option>
                <option value="Surat Rekomendasi">Surat Rekomendasi</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Keterangan (Opsional)</label>
            <textarea name="keterangan" class="form-control" rows="3"></textarea>
        </div>

        <button class="btn btn-success">Kirim Permohonan</button>
    </form>
</div>
@endsection
