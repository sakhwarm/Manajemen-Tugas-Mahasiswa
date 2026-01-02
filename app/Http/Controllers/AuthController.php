<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(){
        return view('auth/login');
    }

    public function loginProses(Request $request){
        $request->validate([
            'email' => 'required',
            'password' => 'required|min:8',
        ],[
            'email.required' => 'Email Tidak boleh Kosong',
            'password.required' => 'Password Tidak boleh Kosong',
            'password.min' => 'Password Minimal 8 Karakter',
    ]);

    $data = array(
        'email' => $request->email,
        'password' => $request->password,
    );
    if (Auth::attempt($data)){
         return redirect()->route('dashboard')->with('success', 'Anda Berhasil Login');
    }else{
         return redirect()->back()->with('error', 'Email atau Password Salah');
    }
       
    }

    public function logout(){
        Auth::logout();

        return redirect()->route('login')->with('success', 'Anda Behasil Logout');
    }

    public function register(){
        return view('auth/register');
    }

    public function registerProses(Request $request){
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ],[
            'nama.required' => 'Nama tidak boleh kosong',
            'email.required' => 'Email tidak boleh kosong',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password), 
            'pengguna' => 'Mahasiswa', 
            'is_tugas' => 0,
            
    ]);

        return redirect()->back()->with('success', 'Registrasi berhasil. Silakan login');

    }

}
