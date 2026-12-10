<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;

class PesananController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::with([
            'reservasi.pelanggan',
            'reservasi.meja',
            'diskon',
            'detailPesanan.menu',
            'detailPesanan.bundle'
        ])->latest('id_pesanan')->get();

        return response()->json([
            'berhasil' => true,
            'data' => $pesanan
        ]);
    }

    public function show($id)
    {
        $pesanan = Pesanan::with([
            'reservasi.pelanggan',
            'reservasi.meja',
            'diskon',
            'detailPesanan.menu',
            'detailPesanan.bundle'
        ])->find($id);

        if (!$pesanan) {
            return response()->json([
                'berhasil' => false,
                'pesan' => 'Pesanan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'berhasil' => true,
            'data' => $pesanan
        ]);
    }
}