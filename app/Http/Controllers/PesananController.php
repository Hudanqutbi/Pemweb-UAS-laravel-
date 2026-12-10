<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Reservasi;
use App\Models\Menu;
use App\Models\Bundle;
use App\Models\Diskon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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

    // CHECKOUT
    public function checkout(Request $request)
    {
        $data = $request->validate([
            'id_reservasi' => 'required|integer|exists:reservasi,id_reservasi',

            'items' => 'required|array|min:1',

            'items.*.tipe' => 'required|in:menu,bundle',
            'items.*.kode' => 'required|string',
            'items.*.jumlah' => 'required|integer|min:1|max:50',
        ]);

        return DB::transaction(function () use ($data) {

            $reservasi = Reservasi::where(
                'id_reservasi',
                $data['id_reservasi']
            )->lockForUpdate()->first();

            if (!$reservasi) {
                return response()->json([
                    'berhasil' => false,
                    'pesan' => 'Reservasi tidak ditemukan.'
                ], 404);
            }

            // Satu reservasi hanya boleh mempunyai satu pesanan.
            if (Pesanan::where('id_reservasi', $reservasi->id_reservasi)->exists()) {
                return response()->json([
                    'berhasil' => false,
                    'pesan' => 'Pesanan untuk reservasi ini sudah dibuat.'
                ], 409);
            }

            $subtotal = 0;
            $detailItems = [];

            foreach ($data['items'] as $item) {

                if ($item['tipe'] === 'menu') {

                    $produk = Menu::where('kode_menu', $item['kode'])
                        ->where('status_tersedia', true)
                        ->first();

                    if (!$produk) {
                        throw new \Exception(
                            'Menu ' . $item['kode'] . ' tidak tersedia.'
                        );
                    }

                    $harga = (float) $produk->harga;
                    $jumlah = $item['jumlah'];
                    $subtotalItem = $harga * $jumlah;

                    $detailItems[] = [
                        'id_menu' => $produk->id_menu,
                        'id_bundle' => null,
                        'jumlah' => $jumlah,
                        'harga_satuan' => $harga,
                        'subtotal_item' => $subtotalItem,
                    ];

                } else {

                    $produk = Bundle::where('kode_bundle', $item['kode'])
                        ->where('status_tersedia', true)
                        ->first();

                    if (!$produk) {
                        throw new \Exception(
                            'Paket ' . $item['kode'] . ' tidak tersedia.'
                        );
                    }

                    $harga = (float) $produk->harga_bundle;
                    $jumlah = $item['jumlah'];
                    $subtotalItem = $harga * $jumlah;

                    $detailItems[] = [
                        'id_menu' => null,
                        'id_bundle' => $produk->id_bundle,
                        'jumlah' => $jumlah,
                        'harga_satuan' => $harga,
                        'subtotal_item' => $subtotalItem,
                    ];
                }

                $subtotal += $subtotalItem;
            }

            // Cari diskon tertinggi yang memenuhi jumlah orang.
            $diskon = Diskon::where('status_aktif', true)
                ->where('minimal_orang', '<=', $reservasi->jumlah_orang)
                ->orderByDesc('persentase_diskon')
                ->first();

            $persentase = $diskon
                ? (float) $diskon->persentase_diskon
                : 0;

            $nominalDiskon = $subtotal * ($persentase / 100);
            $total = $subtotal - $nominalDiskon;

            // Simpan pesanan.
            $pesanan = Pesanan::create([
                'kode_pesanan' => 'PSN-' . strtoupper(Str::random(8)),
                'id_reservasi' => $reservasi->id_reservasi,
                'id_diskon' => $diskon?->id_diskon,
                'subtotal' => $subtotal,
                'nominal_diskon' => $nominalDiskon,
                'total_harga' => $total,
                'status' => 'menunggu',
            ]);

            // Simpan seluruh detail pesanan.
            foreach ($detailItems as $detail) {
                $pesanan->detailPesanan()->create($detail);
            }

            return response()->json([
                'berhasil' => true,
                'pesan' => 'Checkout berhasil.',
                'data' => [
                    'kode_pesanan' => $pesanan->kode_pesanan,
                    'kode_reservasi' => $reservasi->kode_reservasi,
                    'subtotal' => $subtotal,
                    'persentase_diskon' => $persentase,
                    'nominal_diskon' => $nominalDiskon,
                    'total_harga' => $total,
                    'pesanan' => $pesanan->load([
                        'detailPesanan.menu',
                        'detailPesanan.bundle',
                        'diskon'
                    ])
                ]
            ], 201);
        });
    }
}