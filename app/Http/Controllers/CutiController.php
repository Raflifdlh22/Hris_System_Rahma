<?php

namespace App\Http\Controllers;

use App\Models\Cuti;
use App\Models\Karyawan;
use Illuminate\Http\Request;

class CutiController extends Controller
{
    // 👨‍💼 Admin lihat semua
    public function index()
    {
        $cutis = Cuti::with('karyawan')->latest()->get();
        return view('cuti.index', compact('cutis'));
    }

    // 👤 Form pegawai
    public function create()
    {
        $karyawans = Karyawan::all();
        return view('cuti.create', compact('karyawans'));
    }

    // 👤 Simpan pengajuan
    public function store(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required',
            'tanggal_mulai' => 'required',
            'tanggal_selesai' => 'required',
            'alasan' => 'required'
        ]);

        Cuti::create([
            'karyawan_id' => $request->karyawan_id,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'alasan' => $request->alasan,
            'status' => 'pending'
        ]);

        return redirect()->back()->with('success', 'Pengajuan cuti berhasil');
    }

    // ✅ Approval
    public function approve($id)
    {
        $cuti = Cuti::findOrFail($id);
        $cuti->update(['status' => 'disetujui']);

        return back()->with('success', 'Cuti disetujui');
    }

    // ❌ Tolak
    public function reject($id)
    {
        $cuti = Cuti::findOrFail($id);
        $cuti->update(['status' => 'ditolak']);

        return back()->with('success', 'Cuti ditolak');
    }
}
