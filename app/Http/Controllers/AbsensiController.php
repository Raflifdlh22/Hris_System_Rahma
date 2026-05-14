<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    // =========================================
    // FORM ABSENSI
    // =========================================
    public function index()
    {
        $absensis = Absensi::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('pegawai.absensi.index', compact('absensis'));
    }



    // =========================================
    // FORM CREATE
    // =========================================
    public function create()
    {
        return view('pegawai.absensi.create');
    }



    // =========================================
    // SIMPAN ABSENSI
    // =========================================
    public function store(Request $request)
    {
        $request->validate([
            'latitude' => 'required',
            'longitude' => 'required',
            'foto' => 'required|image'
        ]);


        // =========================================
        // KOORDINAT KANTOR
        // =========================================
        $officeLat = -6.200000;
        $officeLon = 106.816666;


        // =========================================
        // HITUNG JARAK (METER)
        // =========================================
        $distance = $this->distance(
            $officeLat,
            $officeLon,
            $request->latitude,
            $request->longitude
        );


        // =========================================
        // VALIDASI RADIUS
        // =========================================
        if ($distance > 100) {

            return back()->with(
                'error',
                'Anda berada di luar radius kantor'
            );
        }


        // =========================================
        // UPLOAD FOTO
        // =========================================
        $foto = $request->file('foto')
            ->store('absensi', 'public');


        // =========================================
        // SIMPAN
        // =========================================
        Absensi::create([
            'user_id' => auth()->id(),
            'tanggal' => now(),
            'jam_masuk' => now(),
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'foto' => $foto,
            'jarak' => $distance,
            'status' => 'hadir'
        ]);


        return redirect()
            ->route('pegawai.absensi.index')
            ->with('success', 'Absensi berhasil');
    }



    // =========================================
    // FUNCTION HITUNG JARAK
    // =========================================
    private function distance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) *
            cos(deg2rad($lat2)) *
            sin($dLon / 2) *
            sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
