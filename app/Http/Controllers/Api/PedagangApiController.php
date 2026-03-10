<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pedagang;
use Illuminate\Http\JsonResponse;

class PedagangApiController extends Controller
{
    private function success($data, string $message = 'Berhasil'): JsonResponse
    {
        return response()->json(['success' => true, 'message' => $message, 'data' => $data]);
    }

    private function error(string $message, int $code = 404): JsonResponse
    {
        return response()->json(['success' => false, 'message' => $message, 'data' => null], $code);
    }

    public function index(): JsonResponse
    {
        try {
            $pedagangs = Pedagang::with('kios.pasar')->latest()->get()->map(fn($p) => [
                'id'            => $p->id,
                'nama_pedagang' => $p->nama_pedagang,
                'no_telepon'    => $p->no_telepon,
                'foto_url'      => $p->foto_url,
                'kios_id'       => $p->kios_id,
                'nama_kios'     => $p->kios?->nama_kios,
                'nama_pasar'    => $p->kios?->pasar?->nama_pasar,
                'created_at'    => $p->created_at,
            ]);
            return $this->success($pedagangs, 'Data pedagang berhasil diambil');
        } catch (\Exception $e) {
            return $this->error('Terjadi kesalahan server', 500);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $pedagang = Pedagang::with(['kios.pasar', 'barangs'])->find($id);

            if (!$pedagang) {
                return $this->error('Pedagang tidak ditemukan');
            }

            $result = [
                'id'            => $pedagang->id,
                'nama_pedagang' => $pedagang->nama_pedagang,
                'no_telepon'    => $pedagang->no_telepon,
                'foto_url'      => $pedagang->foto_url,
                'kios'          => [
                    'id'         => $pedagang->kios?->id,
                    'nama_kios'  => $pedagang->kios?->nama_kios,
                    'nama_pasar' => $pedagang->kios?->pasar?->nama_pasar,
                    'latitude'   => $pedagang->kios?->latitude,
                    'longitude'  => $pedagang->kios?->longitude,
                ],
                'barangs' => $pedagang->barangs->map(fn($b) => [
                    'id'          => $b->id,
                    'nama_barang' => $b->nama_barang,
                    'kategori'    => $b->kategori,
                    'harga'       => $b->harga,
                    'satuan'      => $b->satuan,
                    'stok'        => $b->stok,
                    'gambar_url'  => $b->gambar_url,
                ]),
            ];

            return $this->success($result, 'Detail pedagang berhasil diambil');
        } catch (\Exception $e) {
            return $this->error('Terjadi kesalahan server', 500);
        }
    }
}
