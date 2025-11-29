<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Krs;
use App\Models\Student;

class KrsMahasiswaController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $student = Student::where('user_id', $user->id)->first();

        // Ambil KRS berdasarkan semester terbaru
        $krs = Krs::with(['items.course', 'items.lecturer'])
            ->where('student_id', $student->id)
            ->orderByDesc('semester')
            ->first();

        return view('mahasiswa.krs.index', [
            'title' => 'Kartu Rencana Studi',
            'krs' => $krs
        ]);
    }
}
