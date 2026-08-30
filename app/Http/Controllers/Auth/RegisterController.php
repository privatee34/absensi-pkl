<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        if (Auth::check()) {
            return redirect()->route('peserta.beranda');
        }
        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name'           => $request->input('name'),
            'email'          => $request->input('email'),
            'password'       => Hash::make($request->input('password')),
            'role'           => 'participant',
            'participant_id' => $request->input('participant_id'),
            'school'         => $request->input('school'),
            'major'          => $request->input('major'),
            'class_name'     => $request->input('class_name'),
            'phone'          => $request->input('phone'),
            'status'         => 'active',
        ]);

        Auth::login($user);

        return redirect()->route('peserta.beranda')->with('success', 'Pendaftaran akun berhasil! Selamat datang, ' . $user->name . '!');
    }
}
