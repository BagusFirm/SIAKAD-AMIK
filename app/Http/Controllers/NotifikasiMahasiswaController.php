<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Notifikasi;

class NotifikasiMahasiswaController extends Controller
{
    /**
     * Tampilkan semua notifikasi mahasiswa.
     */
    public function index()
    {
        $notifikasi = Notifikasi::where('mahasiswa_id', Auth::user()->id)
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('mahasiswa.notifikasi.index', compact('notifikasi'));
    }

    /**
     * Tandai satu notifikasi sebagai dibaca.
     */
    public function update($id)
    {
        $notif = Notifikasi::where('mahasiswa_id', Auth::user()->id)
                    ->where('id', $id)
                    ->firstOrFail();

        $notif->update([
            'status' => 'dibaca'
        ]);

        return back()->with('success', 'Notifikasi ditandai telah dibaca.');
    }

    /**
     * Tandai semua notifikasi sebagai dibaca.
     */
    public function readAll()
    {
        Notifikasi::where('mahasiswa_id', Auth::user()->id)
            ->where('status', 'belum')
            ->update(['status' => 'dibaca']);

        return back()->with('success', 'Semua notifikasi berhasil ditandai dibaca.');
    }

    /**
     * Hapus notifikasi tertentu.
     */
    public function destroy($id)
    {
        $notif = Notifikasi::where('mahasiswa_id', Auth::user()->id)
                    ->where('id', $id)
                    ->firstOrFail();

        $notif->delete();

        return back()->with('success', 'Notifikasi berhasil dihapus.');
    }

    /**
     * Hapus semua notifikasi mahasiswa.
     */
    public function destroyAll()
    {
        Notifikasi::where('mahasiswa_id', Auth::user()->id)->delete();

        return back()->with('success', 'Semua notifikasi berhasil dihapus.');
    }
}
