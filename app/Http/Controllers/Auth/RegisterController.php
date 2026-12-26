<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
class RegisterController extends Controller
{
    //

    public function index()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
       if($request->password !== $request->password_confirmation)
        {
            return redirect()->back()->with('error', 'password tidak sesuai');
        }
       $cekEmail = User::where('email', $request->email)->exists();
       if ($cekEmail) {
           return redirect()->back()->with('error', 'Email sudah terdaftar');
       }
       $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed'
       ]);

         $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);


        return redirect()->route('login')->with('success', 'Registrasi Berhasil, Silakan Login');
    }
}
