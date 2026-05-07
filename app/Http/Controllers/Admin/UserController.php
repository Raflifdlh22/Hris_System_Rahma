<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Karyawan;
use Illuminate\Support\Facades\Hash;


class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'jabatan' => 'required'
        ]);

        // 🔐 password default
        $password = 'password123';

        // 🧑‍💻 buat user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($password),
        ]);

        // 🎯 assign role pegawai (Spatie)
        $user->assignRole('pegawai');

        // 🧑‍💼 buat data karyawan
        Karyawan::create([
            'user_id' => $user->id,
            'nama' => $request->name,
            'email' => $request->email,
            'jabatan' => $request->jabatan,
        ]);

        return redirect()->route('admin.user')->with('success', 'User berhasil dibuat. Password: ' . $password);
    }
}
