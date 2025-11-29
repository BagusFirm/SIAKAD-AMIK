<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Ta;

class TaMahasiswaController extends Controller
{
    public function index()
    {
        $student = Auth::user()->student;
        $ta = Ta::where('student_id', $student->id)->latest()->get();

        return view('mahasiswa.ta.index', compact('ta'));
    }

    public function create()
    {
        return view('mahasiswa.ta.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $student = Auth::user()->student;

        Ta::create([
            'student_id' => $student->id,
            'judul'      => $request->judul,
            'deskripsi'  => $request->deskripsi,
            'status'     => 'Pending',
        ]);

        return redirect()->route('ta.index')->with('success', 'Pengajuan TA berhasil dikirim!');
    }
}
