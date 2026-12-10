<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RestorasaSeeder extends Seeder
{
    public function run(): void
    {
        // DATA MEJA
        DB::table('meja')->insert([
            ['nomor_meja' => 'Meja 1', 'jenis_meja' => 'Indoor', 'kapasitas_min' => 2, 'kapasitas_max' => 4],
            ['nomor_meja' => 'Meja 2', 'jenis_meja' => 'Indoor', 'kapasitas_min' => 2, 'kapasitas_max' => 4],
            ['nomor_meja' => 'Meja 3', 'jenis_meja' => 'Indoor', 'kapasitas_min' => 4, 'kapasitas_max' => 6],
            ['nomor_meja' => 'Meja 4', 'jenis_meja' => 'Outdoor', 'kapasitas_min' => 2, 'kapasitas_max' => 4],
            ['nomor_meja' => 'Meja 5', 'jenis_meja' => 'Outdoor', 'kapasitas_min' => 4, 'kapasitas_max' => 8],
            ['nomor_meja' => 'Bar 1', 'jenis_meja' => 'Bar Table', 'kapasitas_min' => 1, 'kapasitas_max' => 2],
            ['nomor_meja' => 'Bar 2', 'jenis_meja' => 'Bar Table', 'kapasitas_min' => 1, 'kapasitas_max' => 3],
            ['nomor_meja' => 'VIP 1', 'jenis_meja' => 'VIP', 'kapasitas_min' => 8, 'kapasitas_max' => 12],
        ]);

        // DATA MENU
        DB::table('menu')->insert([
            ['kode_menu' => 'm1', 'nama_menu' => 'Nasi Goreng Spesial', 'kategori' => 'Makanan', 'harga' => 35000, 'deskripsi' => 'Nasi goreng spesial restoran', 'gambar' => 'nasi_goreng.jpg'],
            ['kode_menu' => 'm2', 'nama_menu' => 'Chicken Steak', 'kategori' => 'Makanan', 'harga' => 45000, 'deskripsi' => 'Chicken steak dengan pelengkap', 'gambar' => 'chicken_steak.jpg'],
            ['kode_menu' => 'm3', 'nama_menu' => 'Beef Burger', 'kategori' => 'Makanan', 'harga' => 50000, 'deskripsi' => 'Burger daging sapi', 'gambar' => 'beef_burger.jpg'],
            ['kode_menu' => 'm4', 'nama_menu' => 'Pasta Carbonara', 'kategori' => 'Makanan', 'harga' => 40000, 'deskripsi' => 'Pasta dengan saus carbonara', 'gambar' => 'pasta_carbonara.jpg'],
            ['kode_menu' => 'm5', 'nama_menu' => 'Ayam Bakar', 'kategori' => 'Makanan', 'harga' => 42000, 'deskripsi' => 'Ayam bakar dengan bumbu spesial', 'gambar' => 'ayam_bakar.jpeg'],
            ['kode_menu' => 'm6', 'nama_menu' => 'Sop Buntut', 'kategori' => 'Makanan', 'harga' => 55000, 'deskripsi' => 'Sop buntut hangat', 'gambar' => 'sop_buntut.jpeg'],
            ['kode_menu' => 'd1', 'nama_menu' => 'Es Teh Manis', 'kategori' => 'Minuman', 'harga' => 8000, 'deskripsi' => 'Es teh manis segar', 'gambar' => 'es_teh.jpeg'],
            ['kode_menu' => 'd2', 'nama_menu' => 'Es Jeruk', 'kategori' => 'Minuman', 'harga' => 10000, 'deskripsi' => 'Minuman jeruk segar', 'gambar' => 'es_jeruk.jpeg'],
            ['kode_menu' => 'd3', 'nama_menu' => 'Matcha Latte', 'kategori' => 'Minuman', 'harga' => 18000, 'deskripsi' => 'Minuman matcha latte', 'gambar' => 'matcha_late.jpeg'],
            ['kode_menu' => 's1', 'nama_menu' => 'Puding Karamel', 'kategori' => 'Dessert', 'harga' => 15000, 'deskripsi' => 'Puding karamel', 'gambar' => 'pudding.jpeg'],
            ['kode_menu' => 's2', 'nama_menu' => 'Es Krim Vanilla', 'kategori' => 'Dessert', 'harga' => 20000, 'deskripsi' => 'Es krim rasa vanilla', 'gambar' => 'ice_cream.jpg'],
        ]);

        // DATA BUNDLE
        DB::table('bundle')->insert([
            ['kode_bundle' => 'b1', 'nama_bundle' => 'Paket Hemat 2-4 Orang', 'deskripsi' => '2 menu + 2 minuman + 2 dessert', 'harga_normal' => 150000, 'harga_bundle' => 120000],
            ['kode_bundle' => 'b2', 'nama_bundle' => 'Paket Family 5-8 Orang', 'deskripsi' => '5 menu + 4 minuman + 1 dessert', 'harga_normal' => 260000, 'harga_bundle' => 210000],
            ['kode_bundle' => 'b3', 'nama_bundle' => 'Paket VIP 9-12 Orang', 'deskripsi' => '8 menu + 6 minuman + 1 dessert', 'harga_normal' => 480000, 'harga_bundle' => 360000],
        ]);

        // DATA DETAIL BUNDLE
        $isiBundle = [
            ['b1', 'm1', 2],
            ['b1', 'd1', 2],
            ['b1', 's1', 2],
            ['b2', 'm1', 3],
            ['b2', 'm2', 2],
            ['b2', 'd1', 4],
            ['b2', 's1', 1],
            ['b3', 'm1', 4],
            ['b3', 'm2', 2],
            ['b3', 'm3', 2],
            ['b3', 'd1', 4],
            ['b3', 'd2', 2],
            ['b3', 's1', 1],
        ];

        foreach ($isiBundle as [$kodeBundle, $kodeMenu, $jumlah]) {
            $idBundle = DB::table('bundle')
                ->where('kode_bundle', $kodeBundle)
                ->value('id_bundle');

            $idMenu = DB::table('menu')
                ->where('kode_menu', $kodeMenu)
                ->value('id_menu');

            DB::table('detail_bundle')->insert([
                'id_bundle' => $idBundle,
                'id_menu' => $idMenu,
                'jumlah' => $jumlah,
            ]);
        }

        // DATA DISKON
        DB::table('diskon')->insert([
            ['nama_diskon' => 'Diskon Rombongan 2 Orang', 'minimal_orang' => 2, 'persentase_diskon' => 0],
            ['nama_diskon' => 'Diskon Rombongan 4 Orang', 'minimal_orang' => 4, 'persentase_diskon' => 5],
            ['nama_diskon' => 'Diskon Rombongan 6 Orang', 'minimal_orang' => 6, 'persentase_diskon' => 10],
            ['nama_diskon' => 'Diskon Rombongan 8 Orang', 'minimal_orang' => 8, 'persentase_diskon' => 15],
            ['nama_diskon' => 'Diskon Rombongan 10 Orang', 'minimal_orang' => 10, 'persentase_diskon' => 20],
        ]);
    }
}