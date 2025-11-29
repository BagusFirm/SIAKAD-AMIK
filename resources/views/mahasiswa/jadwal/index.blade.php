@extends('layout.app')

@section('content')
<div class="container mt-4">
    <h3 class="mb-3">Jadwal Kuliah</h3>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-bordered mb-0">
                <thead>
                    <tr>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Mata Kuliah</th>
                        <th>Dosen Pengampu</th>
                        <th>Ruangan</th>
                        <th>Tipe</th>
                        <th>Semester</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jadwal as $item)
                        <tr>
                            <td>{{ $item->day }}</td>
                            <td>{{ $item->start_time }} - {{ $item->end_time }}</td>
                            <td>{{ $item->course->name ?? '-' }}</td>
                            <td>{{ $item->lecturer->name ?? '-' }}</td>
                            <td>{{ $item->room->name ?? '-' }}</td>
                            <td>{{ strtoupper($item->type) }}</td>
                            <td>{{ $item->semester }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-3">Belum ada jadwal kuliah.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
