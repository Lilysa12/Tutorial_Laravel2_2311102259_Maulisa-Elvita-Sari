<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // 1. Menampilkan halaman login [cite: 3]
    public function login()
    {
        return view('login');
    }

    // 2. Menerima data submit login dan cek DB [cite: 4]
    public function auth(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Jika email dan password ada di DB, redirect ke halaman home [cite: 5]
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/home');
        }

        // Jika gagal, kembali ke login dengan pesan error
        return back()->with('error', 'Email / password salah');
    }

    // 3. Menampilkan halaman registrasi [cite: 6]
    public function registration()
    {
        return view('registration');
    }

    // 4. Menerima data submit registrasi, insert ke DB, lalu redirect [cite: 7]
    public function register(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:5'
        ]);

        // Enkripsi password sebelum masuk DB
        $validatedData['password'] = Hash::make($validatedData['password']);
        
        User::create($validatedData);

        return redirect('/registration')->with('success', 'Registrasi berhasil');
    }

    // 5. Menampilkan halaman home dengan nama user [cite: 8]
    public function home()
    {
        // Jika user belum login, redirect ke halaman login [cite: 9]
        if (!Auth::check()) {
            return redirect('/login');
        }
        
        return view('home');
    }

    // 6. Proses logout dan redirect ke login [cite: 10]
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }
}