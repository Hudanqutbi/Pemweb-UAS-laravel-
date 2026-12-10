<?php

namespace App\Http\Controllers;

use App\Models\Meja;

class MejaController extends Controller
{
    public function index()
    {
        $meja = Meja::where('status_aktif', true)
            ->orderBy('id_meja')
            ->get();

        return response()->json([
            'berhasil' => true,
            'data' => $meja
        ]);
    }

    public function show($id)
    {
        $meja = Meja::find($id);

        if (!$meja) {
            return response()->json([
                'berhasil' => false,
                'pesan' => 'Meja tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'berhasil' => true,
            'data' => $meja
        ]);
    }
}