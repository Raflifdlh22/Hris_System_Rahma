<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * FORM PROFILE
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }



    /**
     * UPDATE PROFILE
     */
    public function update(Request $request): RedirectResponse
    {
        // VALIDASI
        $request->validate([

            'name' => 'required|string|max:255',

            'email' => 'required|email|max:255',

            'password' => 'nullable|min:6',

        ]);



        // AMBIL USER LOGIN
        $user = $request->user();



        // UPDATE DATA
        $user->name = $request->name;

        $user->email = $request->email;



        // UPDATE PASSWORD JIKA DIISI
        if ($request->password) {

            $user->password = Hash::make(
                $request->password
            );
        }



        // SIMPAN
        $user->save();



        return Redirect::route('profile.edit')
            ->with(
                'status',
                'profile-updated'
            );
    }



    /**
     * DELETE ACCOUNT
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([

            'password' => [
                'required',
                'current_password'
            ],

        ]);



        $user = $request->user();



        Auth::logout();



        $user->delete();



        $request->session()->invalidate();

        $request->session()->regenerateToken();



        return Redirect::to('/');
    }
}
