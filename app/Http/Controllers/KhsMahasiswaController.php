<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Khs;
use App\Models\Mahasiswa;

class KhsMahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $semester = $request->semester ?? 1;

        $mahasiswaId = auth()->user()->mahasiswa->id;

        // Ambil data KHS + relasi nilai & bobot
        $khs = Khs::with(['matakuliah', 'grade.gradeWeight'])
            ->where('mahasiswa_id', $mahasiswaId)
            ->where('semester', $semester)
            ->get();

        $totalBobot = 0;
        $totalSks = 0;

        foreach ($khs as $item) {
            $weight = $item->grade->gradeWeight->weight ?? 0;
            $totalBobot += $weight * $item->matakuliah->sks;
            $totalSks += $item->matakuliah->sks;
        }

        $ips = $totalSks > 0 ? number_format($totalBobot / $totalSks, 2) : 0;

        return view('mahasiswa.khs.index', compact('khs', 'ips', 'semester'));
    }
}
