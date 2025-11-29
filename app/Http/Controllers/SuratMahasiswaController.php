<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Surat;

class SuratMahasiswaController extends Controller
{
    public function index()
    {
        $student = Auth::user()->student;

        $surat = Surat::where('student_id', $student->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('mahasiswa.surat.index', compact('surat'));
    }

    public function create()
    {
        return view('mahasiswa.surat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_surat' => 'required|string',
            'keterangan'  => 'nullable|string',
        ]);

        $student = Auth::user()->student;

        Surat::create([
            'student_id'  => $student->id,
            'jenis_surat' => $request->jenis_surat,
            'keterangan'  => $request->keterangan,
            'status'      => 'Pending'
        ]);

        return redirect()->route('surat.index')->with('success', 'Permohonan surat berhasil diajukan!');
    }
}
