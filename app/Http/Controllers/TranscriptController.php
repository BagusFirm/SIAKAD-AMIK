<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TranscriptController extends Controller
{
    public function index()
    {
        $student = Student::where('user_id', Auth::id())->firstOrFail();

        // semua nilai berdasarkan mahasiswa
        $grades = Grade::with(['course'])
            ->where('student_id', $student->id)
            ->orderBy('semester', 'ASC')
            ->get();

        // group per semester untuk tampilan transkrip
        $gradesBySemester = $grades->groupBy('semester');

        // hitung ipk
        $totalSks = 0;
        $totalBobot = 0;

        foreach ($grades as $grade) {
            $bobot = $this->calculateGradePoint($grade->final_score);
            $totalSks += $grade->course->sks;
            $totalBobot += ($bobot * $grade->course->sks);
        }

        $ipk = $totalSks > 0 ? number_format($totalBobot / $totalSks, 2) : 0;

        return view('transcript.index', compact('student', 'gradesBySemester', 'ipk'));
    }

    /**
     * Convert final score to grade point & letter grade automatically
     */
    private function calculateGradePoint($score)
    {
        if ($score >= 85) return 4.0;
        if ($score >= 75) return 3.0;
        if ($score >= 65) return 2.0;
        if ($score >= 55) return 1.0;
        return 0.0;
    }

    /**
     * Determine letter grade
     */
    private function calculateGradeLetter($score)
    {
        if ($score >= 85) return 'A';
        if ($score >= 75) return 'B';
        if ($score >= 65) return 'C';
        if ($score >= 55) return 'D';
        return 'E';
    }
}
