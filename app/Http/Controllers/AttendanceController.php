<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index()
    {
        $student = Auth::user()->student;

        // Ambil semua jadwal yang diikuti mahasiswa
        $schedules = Schedule::whereHas('students', function ($query) use ($student) {
            $query->where('student_id', $student->id);
        })->with(['course', 'lecturer', 'room'])
        ->orderBy('day')
        ->get();

        return view('mahasiswa.absensi.index', compact('schedules'));
    }

    public function detail($scheduleId)
    {
        $student = Auth::user()->student;

        $schedule = Schedule::with(['course', 'lecturer'])
            ->whereHas('students', function ($query) use ($student) {
                $query->where('student_id', $student->id);
            })
            ->findOrFail($scheduleId);

        $attendances = Attendance::where('schedule_id', $scheduleId)
            ->where('student_id', $student->id)
            ->orderBy('pertemuan')
            ->get();

        return view('mahasiswa.absensi.detail', compact('schedule', 'attendances'));
    }

    public function store(Request $request, $scheduleId)
    {
        $request->validate([
            'pertemuan' => 'required|integer',
            'status'    => 'required|string|in:H,S,I,A'
        ]);

        $student = Auth::user()->student;

        Attendance::updateOrCreate(
            [
                'schedule_id' => $scheduleId,
                'student_id'  => $student->id,
                'pertemuan'   => $request->pertemuan,
            ],
            [
                'status'      => $request->status,
            ]
        );

        return back()->with('success', 'Absensi berhasil disimpan!');
    }
}
