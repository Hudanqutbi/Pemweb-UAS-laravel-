<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menu = Menu::where('status_tersedia', true)
            ->orderBy('id_menu')
            ->get();

        return response()->json([
            'berhasil' => true,
            'data' => $menu
        ]);
    }

    public function show($id)
    {
        $menu = Menu::find($id);

        if (!$menu) {
            return response()->json([
                'berhasil' => false,
                'pesan' => 'Menu tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'berhasil' => true,
            'data' => $menu
        ]);
    }
}