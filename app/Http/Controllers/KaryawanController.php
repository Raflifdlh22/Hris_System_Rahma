<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $karyawans = Karyawan::with('user')
            ->latest()
            ->get();

        return view('karyawan.index', compact('karyawans'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // ambil user yang belum punya data karyawan
        $users = User::doesntHave('karyawan')->get();

        return view('karyawan.create', compact('users'));
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'jabatan' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:20',
        ]);



        Karyawan::create([
            'user_id' => $request->user_id,
            'jabatan' => $request->jabatan,
            'no_hp' => $request->no_hp,
        ]);



        return redirect()
            ->route('karyawan.index')
            ->with(
                'success',
                'Data karyawan berhasil ditambahkan.'
            );
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $karyawan = Karyawan::findOrFail($id);

        return view('karyawan.edit', compact('karyawan'));
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'jabatan' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:20',
        ]);



        $karyawan = Karyawan::findOrFail($id);

        $karyawan->update([
            'jabatan' => $request->jabatan,
            'no_hp' => $request->no_hp,
        ]);



        return redirect()
            ->route('karyawan.index')
            ->with(
                'success',
                'Data karyawan berhasil diperbarui.'
            );
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $karyawan = Karyawan::findOrFail($id);

        $karyawan->delete();



        return redirect()
            ->route('karyawan.index')
            ->with(
                'success',
                'Data karyawan berhasil dihapus.'
            );
    }
}
