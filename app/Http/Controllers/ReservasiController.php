<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\Pelanggan;
use App\Models\Meja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ReservasiController extends Controller
{
    public function show($id)
    {
        $reservasi = Reservasi::with(['pelanggan', 'meja'])
            ->find($id);

        if (!$reservasi) {
            return response()->json([
                'berhasil' => false,
                'pesan' => 'Reservasi tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'berhasil' => true,
            'data' => $reservasi
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_pelanggan' => 'required|integer',
            'id_meja' => 'required|integer',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required|date_format:H:i',
            'jumlah_orang' => 'required|integer|min:1',
            'catatan' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($data) {

            $pelanggan = Pelanggan::find($data['id_pelanggan']);

            if (!$pelanggan) {
                return response()->json([
                    'berhasil' => false,
                    'pesan' => 'Pelanggan tidak ditemukan'
                ], 404);
            }

            $meja = Meja::where('id_meja', $data['id_meja'])
                ->where('status_aktif', true)
                ->lockForUpdate()
                ->first();

            if (!$meja) {
                return response()->json([
                    'berhasil' => false,
                    'pesan' => 'Meja tidak ditemukan atau tidak aktif'
                ], 404);
            }

            $orang = $data['jumlah_orang'];

            if (
                $orang < $meja->kapasitas_min ||
                $orang > $meja->kapasitas_max
            ) {
                return response()->json([
                    'berhasil' => false,
                    'pesan' => 'Jumlah orang tidak sesuai kapasitas meja'
                ], 400);
            }

            $mulai = Carbon::createFromFormat(
                'H:i',
                $data['jam_mulai']
            );

            $selesai = $mulai->copy()->addHours(2);

            if ($selesai->format('Y-m-d') !== $mulai->format('Y-m-d')) {
                return response()->json([
                    'berhasil' => false,
                    'pesan' => 'Reservasi tidak boleh melewati tengah malam'
                ], 400);
            }

            $bentrok = Reservasi::where('id_meja', $meja->id_meja)
                ->whereDate('tanggal', $data['tanggal'])
                ->where('jam_mulai', '<', $selesai->format('H:i:s'))
                ->where('jam_selesai', '>', $mulai->format('H:i:s'))
                ->where('status', '<>', 'dibatalkan')
                ->exists();

            if ($bentrok) {
                return response()->json([
                    'berhasil' => false,
                    'pesan' => 'Meja sudah dipesan pada jam tersebut'
                ], 409);
            }

            $reservasi = Reservasi::create([
                'kode_reservasi' => 'RSV-' . strtoupper(Str::random(8)),
                'id_pelanggan' => $pelanggan->id_pelanggan,
                'id_meja' => $meja->id_meja,
                'tanggal' => $data['tanggal'],
                'jam_mulai' => $mulai->format('H:i:s'),
                'jam_selesai' => $selesai->format('H:i:s'),
                'jumlah_orang' => $orang,
                'catatan' => $data['catatan'] ?? null,
            ]);

            return response()->json([
                'berhasil' => true,
                'pesan' => 'Reservasi berhasil dibuat',
                'data' => $reservasi->load('meja')
            ], 201);
        });
    }
}