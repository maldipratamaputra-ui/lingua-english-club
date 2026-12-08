<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }
    public function showRegister() { return view('auth.register'); }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required','string','max:120'],
            'email' => ['required','email','max:190','unique:users,email', function ($attribute, $value, $fail) {
                if (!str_ends_with(strtolower($value), '@wikrama.sch.id')) $fail('Pendaftaran siswa wajib memakai email @wikrama.sch.id.');
            }],
            'password' => ['required','string','min:8','confirmed'],
        ]);
        $user = User::create(['name'=>$validated['name'],'email'=>strtolower($validated['email']),'password'=>Hash::make($validated['password']),'role'=>'siswa']);
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('dashboard')->with('success','Akun berhasil dibuat. Selamat belajar!');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(['email'=>['required','email'],'password'=>['required','string']]);
        if (!Auth::attempt(['email'=>strtolower($credentials['email']),'password'=>$credentials['password']], $request->boolean('remember'))) {
            return back()->withErrors(['email'=>'Email atau password tidak sesuai.'])->onlyInput('email');
        }
        $request->session()->regenerate();
        return redirect()->intended(route('dashboard'))->with('success','Berhasil masuk ke LINGUA.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success','Kamu sudah keluar dari akun.');
    }
}
