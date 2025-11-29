<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use App\Models\Krs;
use App\Models\KrsItem;

class DashboardMahasiswaController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $student = Student::where('user_id', $user->id)->first();

        // KRS terbaru mahasiswa
        $krs = Krs::where('student_id', $student->id)
            ->latest()
            ->first();

        // Total SKS semester berjalan (jika ada)
        $totalSKS = 0;
        if ($krs) {
            $totalSKS = KrsItem::where('krs_id', $krs->id)->sum('sks');
        }

        return view('mahasiswa.dashboard', [
            'title' => 'Dashboard Mahasiswa',
            'student' => $student,
            'krs' => $krs,
            'totalSKS' => $totalSKS,
        ]);
    }
}
