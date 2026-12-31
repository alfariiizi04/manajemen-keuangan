<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    public function edit()
    {
        return view('auth.password');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'different:current_password', Password::min(8)],
        ]);

        $user = $request->user();
        $user->password = $data['password']; // di-hash oleh cast model
        $user->must_change_password = false;
        $user->save();

        $request->session()->regenerate();

        return redirect()->route('password.edit')->with('success', 'Password berhasil diubah.');
    }
}
