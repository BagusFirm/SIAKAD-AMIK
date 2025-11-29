@extends('layouts.app')

@section('content')
<div class="container mt-3">
    <h3>Transkrip Nilai Akademik</h3>
    <hr>

    <h5>Profil Mahasiswa</h5>
    <table class="table table-bordered w-50">
        <tr><td>NIM</td><td>{{ $student->nim }}</td></tr>
        <tr><td>Nama</td><td>{{ $student->nama }}</td></tr>
        <tr><td>Program Studi</td><td>{{ $student->prodi }}</td></tr>
        <tr><td>Angkatan</td><td>{{ $student->angkatan }}</td></tr>
    </table>

    <h5 class="mt-4">Daftar Nilai Keseluruhan</h5>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Semester</th>
                <th>Kode</th>
                <th>Mata Kuliah</th>
                <th>SKS</th>
                <th>Grade</th>
                <th>Bobot</th>
                <th>SKS × Bobot</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($grades as $grade)
            <tr>
                <td>{{ $grade->semester }}</td>
                <td>{{ $grade->course->kode }}</td>
                <td>{{ $grade->course->nama }}</td>
                <td>{{ $grade->course->sks }}</td>
                <td>{{ $grade->grade }}</td>
                <td>{{ $grade->gradeWeight->weight }}</td>
                <td>{{ $grade->course->sks * $grade->gradeWeight->weight }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h4>IPK: <strong>{{ $ipk }}</strong></h4>

    <a href="{{ route('transcript.download') }}" class="btn btn-danger mt-3">Download PDF</a>
</div>
@endsection
