<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SesiController extends Controller
{
    function index()
    {
        return view('login');
    }

    function login(Request $request)
    {
        $request->validate([
            'email'=>'required',
            'password'=>'required',
        ],[
            'email.required' => 'Email Wajib Di Isi',
            'password.required' => 'Password Wajib Di Isi',
        ]);

        $infologin = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        if(Auth::attempt($infologin)){
            // Kalau ada query redirect, pakai itu
            if ($request->has('redirect')) {
                return redirect()->to($request->input('redirect'));
            }

            // Kalau tidak ada redirect, arahkan default sesuai role
            if(Auth::user()->role == 'admin'){
                return redirect('/dashboard');
            } elseif(Auth::user()->role == 'customer'){
                return redirect('/customer');
            }
        } else {
            return redirect('')->withErrors('Username dan Password yang dimasukan salah atau tidak sesuai')->withInput();
        }
    }


    function registerPage()
    {
        return view('registrasi'); // registrasi.blade.php
    }

    function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ],[
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password wajib diisi',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'customer', // default role
            'password' => Hash::make($request->password),
        ]);

        return redirect('/')->with('success', 'Registrasi berhasil, silahkan login terlebih dahulu!');
    }

    function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/');
    }
}
