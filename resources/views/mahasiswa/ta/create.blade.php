@extends('layouts.mahasiswa')

@section('content')
<div class="container mt-4">
    <h3>Form Pengajuan Judul TA</h3>

    <form action="{{ route('ta.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Judul TA</label>
            <input type="text" name="judul" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi (Opsional)</label>
            <textarea name="deskripsi" class="form-control" rows="4"></textarea>
        </div>

        <button class="btn btn-success">Kirim Pengajuan</button>
    </form>
</div>
@endsection
