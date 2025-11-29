@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Kartu Hasil Studi (KHS) - Semester {{ $semester }}</h3>

    <form method="GET" class="mb-3">
        <select name="semester" onchange="this.form.submit()" class="form-select w-auto">
            @for($i = 1; $i <= 8; $i++)
                <option value="{{ $i }}" {{ $i == $semester ? 'selected' : '' }}>
                    Semester {{ $i }}
                </option>
            @endfor
        </select>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Mata Kuliah</th>
                <th>SKS</th>
                <th>Grade</th>
                <th>Bobot</th>
                <th>SKS x Bobot</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($khs as $item)
                <tr>
                    <td>{{ $item->matakuliah->kode }}</td>
                    <td>{{ $item->matakuliah->nama }}</td>
                    <td>{{ $item->matakuliah->sks }}</td>
                    <td>{{ $item->grade->grade }}</td>
                    <td>{{ $item->grade->gradeWeight->weight }}</td>
                    <td>{{ $item->grade->gradeWeight->weight * $item->matakuliah->sks }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h5>Total IPS: <strong>{{ $ips }}</strong></h5>
</div>
@endsection
