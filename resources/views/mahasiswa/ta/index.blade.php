@extends('layouts.mahasiswa')

@section('content')
<div class="container mt-4">
    <h3 class="mb-3">Pengajuan Tugas Akhir (TA)</h3>

    <a href="{{ route('ta.create') }}" class="btn btn-primary mb-3">+ Ajukan Judul TA</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Status</th>
                <th>Dosen Pembimbing</th>
                <th>Keterangan Admin</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($ta as $item)
                <tr>
                    <td>{{ $item->judul }}</td>
                    <td>
                        <span class="badge
                            @if($item->status == 'Pending') bg-warning
                            @elseif($item->status == 'Disetujui Pembimbing') bg-info
                            @elseif($item->status == 'Disetujui') bg-success
                            @else bg-danger
                            @endif
                        ">
                            {{ $item->status }}
                        </span>
                    </td>
                    <td>
                        {{ $item->lecturer ? $item->lecturer->name : '-' }}
                    </td>
                    <td>{{ $item->catatan_admin ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
