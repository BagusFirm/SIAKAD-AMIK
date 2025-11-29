@extends('layout.app')

@section('content')
<div class="container mt-4">

    <h3 class="mb-3">Dashboard Mahasiswa</h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <p>Nama : <strong>{{ $student->user->name }}</strong></p>
            <p>NIM : <strong>{{ $student->nim }}</strong></p>
            <p>Program Studi : <strong>{{ $student->prodi->nama ?? '-' }}</strong></p>
            <p>IPK : <strong>{{ $student->ipk ?? '-' }}</strong></p>
            <p>Status KRS Terakhir : <strong>{{ $krs->status ?? '-' }}</strong></p>
            <p>Total SKS Semester Ini : <strong>{{ $totalSKS }}</strong></p>
        </div>
    </div>

</div>
@endsection
