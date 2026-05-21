<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Karyawan;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    // =========================================
    // LIST USER
    // =========================================
    public function index()
    {
        $users = User::latest()->get();

        return view('admin.user.index', compact('users'));
    }






    // =========================================
    // FORM CREATE USER
    // =========================================
    public function create()
    {
        $roles = Role::all();

        return view('admin.user.create', compact('roles'));
    }






    // =========================================
    // STORE USER
    // =========================================
    public function store(Request $request)
    {
        // VALIDASI
        $request->validate([

            'name' => 'required',

            'email' => 'required|email|unique:users,email',

            'jabatan' => 'required',

            'role' => 'required',

            'password' => 'required|min:6'

        ]);



        // CREATE USER LOGIN
        $user = User::create([

            'name' => $request->name,

            'email' => $request->email,

            'password' => Hash::make(
                $request->password
            ),

        ]);



        // ASSIGN ROLE
        $user->assignRole(
            $request->role
        );



        // CREATE DATA KARYAWAN
        Karyawan::create([

            'user_id' => $user->id,

            'jabatan' => $request->jabatan,

        ]);



        return redirect()
            ->route('admin.user.index')
            ->with(
                'success',
                'User berhasil dibuat'
            );
    }






    // =========================================
    // FORM EDIT USER
    // =========================================
    public function edit($id)
    {
        // ambil user + relasi karyawan
        $user = User::with('karyawan')
            ->findOrFail($id);



        // ambil role
        $roles = Role::all();



        // ambil data karyawan
        $karyawan = $user->karyawan;



        return view(
            'admin.user.edit',
            compact(
                'user',
                'roles',
                'karyawan'
            )
        );
    }






    // =========================================
    // UPDATE USER
    // =========================================
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);



        // VALIDASI
        $request->validate([

            'name' => 'required',

            'email' => 'required|email|unique:users,email,' . $id,

            'jabatan' => 'required',

            'role' => 'required',

            'password' => 'nullable|min:6'

        ]);



        // UPDATE USER
        $user->update([

            'name' => $request->name,

            'email' => $request->email,

        ]);



        // UPDATE PASSWORD
        if ($request->password) {

            $user->update([

                'password' => Hash::make(
                    $request->password
                )

            ]);
        }



        // UPDATE ROLE
        $user->syncRoles([
            $request->role
        ]);



        // UPDATE KARYAWAN
        Karyawan::where(
            'user_id',
            $user->id
        )->update([

            'jabatan' => $request->jabatan

        ]);



        return redirect()
            ->route('admin.user.index')
            ->with(
                'success',
                'User berhasil diupdate'
            );
    }






    // =========================================
    // DELETE USER
    // =========================================
    public function destroy($id)
    {
        $user = User::findOrFail($id);



        // DELETE KARYAWAN
        Karyawan::where(
            'user_id',
            $user->id
        )->delete();



        // DELETE USER
        $user->delete();



        return redirect()
            ->route('admin.user.index')
            ->with(
                'success',
                'User berhasil dihapus'
            );
    }
}
