<?php

namespace App\Http\Controllers;

use App\Models\Cuti;
use Illuminate\Http\Request;

class CutiController extends Controller
{
    // =====================================================
    // INDEX CUTI
    // =====================================================
    public function index()
    {
        // PEGAWAI → hanya lihat cuti sendiri
        if (auth()->user()->hasRole('pegawai')) {

            $cutis = Cuti::with('karyawan')
                ->where('karyawan_id', auth()->id())
                ->latest()
                ->get();
        }

        // MANAGER → lihat pending approval
        elseif (auth()->user()->hasRole('manager')) {

            $cutis = Cuti::with('karyawan')
                ->where('status', 'pending')
                ->latest()
                ->get();
        }

        // ADMIN & HRD → lihat semua
        else {

            $cutis = Cuti::with('karyawan')
                ->latest()
                ->get();
        }

        return view('cuti.index', compact('cutis'));
    }



    // =====================================================
    // FORM PENGAJUAN CUTI
    // =====================================================
    public function create()
    {
        return view('cuti.create');
    }



    // =====================================================
    // SIMPAN CUTI
    // =====================================================
    public function store(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan' => 'required'
        ]);

        Cuti::create([
            'karyawan_id' => auth()->id(),
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'alasan' => $request->alasan,
            'status' => 'pending'
        ]);

        return redirect()
            ->back()
            ->with('success', 'Pengajuan cuti berhasil dikirim');
    }



    // =====================================================
    // APPROVE CUTI
    // =====================================================
    public function approve($id)
    {
        $cuti = Cuti::findOrFail($id);

        $cuti->update([
            'status' => 'disetujui'
        ]);

        return back()->with('success', 'Cuti berhasil disetujui');
    }



    // =====================================================
    // REJECT CUTI
    // =====================================================
    public function reject($id)
    {
        $cuti = Cuti::findOrFail($id);

        $cuti->update([
            'status' => 'ditolak'
        ]);

        return back()->with('success', 'Cuti berhasil ditolak');
    }
}
