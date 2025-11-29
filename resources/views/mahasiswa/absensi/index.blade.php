@extends('layouts.mahasiswa')

@section('content')
<div class="container mt-4">
    <h3>Absensi: {{ $schedule->course->name }}</h3>
    <p><strong>Dosen:</strong> {{ $schedule->lecturer->name }}</p>
    <p><strong>Total Pertemuan:</strong> {{ $schedule->pertemuan_total }}</p>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Pertemuan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @for($i = 1; $i <= $schedule->pertemuan_total; $i++)
                @php
                    $absen = $attendances->where('pertemuan', $i)->first();
                @endphp

                <tr>
                    <td>{{ $i }}</td>
                    <td>
                        {{ $absen->status ?? '-' }}
                    </td>
                    <td>
                        <form action="{{ route('absensi.store', $schedule->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="pertemuan" value="{{ $i }}">
                            <select name="status" class="form-control d-inline" style="width:120px;">
                                <option value="H">Hadir</option>
                                <option value="S">Sakit</option>
                                <option value="I">Izin</option>
                                <option value="A">Alfa</option>
                            </select>
                            <button class="btn btn-sm btn-success mt-1">Simpan</button>
                        </form>
                    </td>
                </tr>
            @endfor
        </tbody>
    </table>
</div>
@endsection
