@extends('layout.app')

@section('content')
<div class="container mt-4">

    <h3 class="mb-3">Kartu Rencana Studi (KRS)</h3>

    @if ($krs)
        <div class="alert alert-info">
            <b>Semester:</b> {{ $krs->semester }} <br>
            <b>Status:</b> {{ strtoupper($krs->status) }} <br>
            <b>Total SKS:</b> {{ $krs->items->sum('sks') }}
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Mata Kuliah</th>
                            <th>Dosen</th>
                            <th>Kelas</th>
                            <th>SKS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($krs->items as $item)
                            <tr>
                                <td>{{ $item->course->name ?? '-' }}</td>
                                <td>{{ $item->lecturer->user->name ?? '-' }}</td>
                                <td>{{ $item->kelas }}</td>
                                <td>{{ $item->sks }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    @else
        <div class="alert alert-warning text-center">
            KRS belum tersedia pada semester ini.
        </div>
    @endif

</div>
@endsection
