@extends('layouts.mahasiswa')

@section('content')
<div class="container mt-4">
    <h3 class="mb-3">Permohonan Surat Mahasiswa</h3>

    <a href="{{ route('surat.create') }}" class="btn btn-primary mb-3">+ Ajukan Surat Baru</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Jenis Surat</th>
                <th>Keterangan</th>
                <th>Status</th>
                <th>File Surat</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($surat as $s)
            <tr>
                <td>{{ $s->jenis_surat }}</td>
                <td>{{ $s->keterangan ?? '-' }}</td>
                <td>
                    <span class="badge 
                        @if($s->status == 'Pending') bg-warning
                        @elseif($s->status == 'Proses') bg-info
                        @elseif($s->status == 'Selesai') bg-success
                        @else bg-danger
                        @endif">
                        {{ $s->status }}
                    </span>
                </td>
                <td>
                    @if($s->file)
                        <a href="{{ asset('storage/surat/'.$s->file) }}" class="btn btn-success btn-sm" download>Download</a>
                    @else
                        <span>-</span>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection