<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Mail\MailRegister;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class RegisterController extends Controller
{
    public function index()
    {
        $title = 'Registrasi - Al-Tani';
        return view('register', compact('title'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'              => 'required',
            'nip'               => 'required|numeric',
            'email'             => 'required|email:dsn|unique:users,email',
            'no_whatsapp'       => 'required|numeric|unique:users,no_whatsapp',
            'wilayah_binaan'    => 'required',
            'kecamatan'         => 'required',
            'kabupaten'         => 'required',
            'provinsi'          => 'required',
            'captcha'           => 'required|captcha',
        ]);

        $plainPassword = Str::random(8);
        $passwordHash = Hash::make($plainPassword);

        $user = User::create([
            'name'              => $request->name,
            'password'          => $passwordHash,
            'nip'               => $request->nip,
            'email'             => $request->email,
            'no_whatsapp'       => $request->no_whatsapp,
            'wilayah_binaan'    => $request->wilayah_binaan,
            'kecamatan'         => $request->kecamatan,
            'kabupaten'         => $request->kabupaten,
            'provinsi'          => $request->provinsi,
            'status'            => 0
        ]);

        Mail::to($user->email)->send(
            new MailRegister($user->email, $plainPassword)
        );

        return back()->with('alert', 'Pendaftaran Berhasil');
    }
}
