<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PelangganController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:pelanggan,email',
            'no_hp' => 'nullable|string|max:20',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $pelanggan = Pelanggan::create([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'no_hp' => $data['no_hp'] ?? null,
            'password' => Hash::make($data['password']),
        ]);

        return response()->json([
            'berhasil' => true,
            'pesan' => 'Registrasi berhasil',
            'data' => [
                'id_pelanggan' => $pelanggan->id_pelanggan,
                'nama' => $pelanggan->nama,
                'email' => $pelanggan->email,
            ]
        ], 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $pelanggan = Pelanggan::where('email', $data['email'])->first();

        if (!$pelanggan || !Hash::check($data['password'], $pelanggan->password)) {
            return response()->json([
                'berhasil' => false,
                'pesan' => 'Email atau password salah'
            ], 401);
        }

        return response()->json([
            'berhasil' => true,
            'pesan' => 'Login berhasil',
            'data' => [
                'id_pelanggan' => $pelanggan->id_pelanggan,
                'nama' => $pelanggan->nama,
                'email' => $pelanggan->email,
            ]
        ]);
    }
}