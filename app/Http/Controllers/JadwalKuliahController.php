<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Schedule;
use App\Models\Student;

class JadwalKuliahController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $student = Student::where('user_id', $user->id)->first();

        // Load jadwal kuliah mahasiswa berdasarkan pivot schedule_student
        $jadwal = Schedule::with(['course', 'lecturer', 'room'])
            ->whereHas('students', function ($query) use ($student) {
                $query->where('student_id', $student->id);
            })
            ->orderBy('day')
            ->orderBy('start_time')
            ->get();

        return view('mahasiswa.jadwal.index', [
            'title' => 'Jadwal Kuliah',
            'jadwal' => $jadwal
        ]);
    }
}
