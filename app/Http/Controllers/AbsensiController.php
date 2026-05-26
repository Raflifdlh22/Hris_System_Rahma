<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Barryvdh\DomPDF\Facade\Pdf;

class AbsensiController extends Controller
{
    // =====================================================
    // INDEX ABSENSI
    // =====================================================
    public function index(Request $request)
    {
        $query = Absensi::with('user');



        // =========================================
        // FILTER TANGGAL
        // =========================================
        if ($request->tanggal) {

            $query->whereDate(
                'tanggal',
                $request->tanggal
            );
        }



        // =========================================
        // FILTER BULAN
        // =========================================
        if ($request->bulan) {

            $query->whereMonth(
                'tanggal',
                $request->bulan
            );
        }



        // =========================================
        // PEGAWAI HANYA MELIHAT DATA SENDIRI
        // =========================================
        if (auth()->user()->hasRole('pegawai')) {

            $query->where(
                'user_id',
                auth()->id()
            );
        }



        // =========================================
        // GET DATA
        // =========================================
        $absensis = $query
            ->latest()
            ->get();



        return view(
            'absensi.index',
            compact('absensis')
        );
    }






    // =====================================================
    // FORM ABSENSI
    // =====================================================
    public function create()
    {
        return view('absensi.create');
    }






    // =====================================================
    // SIMPAN ABSENSI
    // =====================================================
    public function store(Request $request)
    {
        // =========================================
        // VALIDASI
        // =========================================
        $request->validate([
            'latitude' => 'nullable',
            'longitude' => 'nullable',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png'
        ]);



        // =========================================
        // CEK SUDAH ABSEN HARI INI
        // =========================================
        $cek = Absensi::where(
            'user_id',
            auth()->id()
        )
            ->whereDate(
                'tanggal',
                now()
            )
            ->first();



        if ($cek) {

            return back()->with(
                'error',
                'Anda sudah absen hari ini'
            );
        }



        // =========================================
        // STATUS ABSENSI
        // =========================================
        $status = now()->format('H:i') > '08:00'
            ? 'terlambat'
            : 'hadir';



        // =========================================
        // SIMPAN FOTO
        // =========================================
        $foto = null;

        if ($request->hasFile('foto')) {

            $foto = $request->file('foto')
                ->store('absensi', 'public');
        }



        // =========================================
        // SIMPAN ABSENSI
        // =========================================
        Absensi::create([

            'user_id' => auth()->id(),

            'tanggal' => now()->format('Y-m-d'),

            'jam_masuk' => now()->format('H:i:s'),

            'latitude' => $request->latitude,

            'longitude' => $request->longitude,

            'foto' => $foto,

            'status' => $status

        ]);



        return back()->with(
            'success',
            'Absensi berhasil'
        );
    }






    // =====================================================
    // ABSENSI HARIAN
    // =====================================================
    public function harian(Request $request)
    {
        $tanggal = $request->tanggal ?? now();

        $absensis = Absensi::with('user')
            ->whereDate(
                'tanggal',
                $tanggal
            )
            ->latest()
            ->get();



        return view(
            'absensi.day',
            compact('absensis')
        );
    }






    // =====================================================
    // ABSENSI BULANAN
    // =====================================================
    public function bulanan(Request $request)
    {
        $bulan = $request->bulan ?? now()->month;

        $absensis = Absensi::with('user')
            ->whereMonth(
                'tanggal',
                $bulan
            )
            ->latest()
            ->get();



        return view(
            'absensi.bulanan',
            compact('absensis')
        );
    }

    // =====================================================
    // EXPORT EXCEL CSV
    // =====================================================
    public function exportExcel()
    {
        $fileName = 'laporan-absensi.csv';

        $absensis = \App\Models\Absensi::with('user')
            ->latest()
            ->get();

        $headers = [

            "Content-type"        => "text/csv",

            "Content-Disposition" => "attachment; filename=$fileName",

            "Pragma"              => "no-cache",

            "Cache-Control"       => "must-revalidate",

            "Expires"             => "0"

        ];



        $columns = [

            'No',

            'Nama',

            'Tanggal',

            'Jam Masuk',

            'Status'

        ];



        $callback = function () use ($absensis, $columns) {
            $file = fopen('php://output', 'w');



            fputcsv($file, $columns);



            foreach ($absensis as $key => $a) {
                $row = [

                    $key + 1,

                    $a->user->name ?? '-',

                    $a->tanggal,

                    $a->jam_masuk,

                    $a->status

                ];



                fputcsv($file, $row);
            }



            fclose($file);
        };



        return response()->stream(
            $callback,
            200,
            $headers
        );
    }

    // =====================================================
    // EXPORT PDF
    // =====================================================
    public function exportPdf()
    {
        $absensis = \App\Models\Absensi::with('user')
            ->latest()
            ->get();



        $pdf = Pdf::loadView(
            'absensi.pdf',
            compact('absensis')
        );



        return $pdf->download(
            'laporan-absensi.pdf'
        );
    }
}
