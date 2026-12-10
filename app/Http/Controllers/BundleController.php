<?php

namespace App\Http\Controllers;

use App\Models\Bundle;

class BundleController extends Controller
{
    public function index()
    {
        $bundle = Bundle::with('menu')
            ->where('status_tersedia', true)
            ->orderBy('id_bundle')
            ->get();

        return response()->json([
            'berhasil' => true,
            'data' => $bundle
        ]);
    }

    public function show($id)
    {
        $bundle = Bundle::with('menu')->find($id);

        if (!$bundle) {
            return response()->json([
                'berhasil' => false,
                'pesan' => 'Bundle tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'berhasil' => true,
            'data' => $bundle
        ]);
    }
}