<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pasar;
use Illuminate\Http\JsonResponse;

class PasarApiController extends Controller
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
            $pasars = Pasar::withCount('kios')->latest()->get()->map(function ($p) {
                return [
                    'id'          => $p->id,
                    'nama_pasar'  => $p->nama_pasar,
                    'alamat'      => $p->alamat,
                    'deskripsi'   => $p->deskripsi,
                    'gambar_url'  => $p->gambar_url,
                    'jumlah_kios' => $p->kios_count,
                    'created_at'  => $p->created_at,
                ];
            });
            return $this->success($pasars, 'Data pasar berhasil diambil');
        } catch (\Exception $e) {
            return $this->error('Terjadi kesalahan server', 500);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $pasar = Pasar::with(['kios' => function ($q) {
                $q->withCount('pedagangs');
            }])->find($id);

            if (!$pasar) {
                return $this->error('Pasar tidak ditemukan');
            }

            $result = [
                'id'         => $pasar->id,
                'nama_pasar' => $pasar->nama_pasar,
                'alamat'     => $pasar->alamat,
                'deskripsi'  => $pasar->deskripsi,
                'gambar_url' => $pasar->gambar_url,
                'kios'       => $pasar->kios->map(fn($k) => [
                    'id'              => $k->id,
                    'nama_kios'       => $k->nama_kios,
                    'nomor_kios'      => $k->nomor_kios,
                    'latitude'        => $k->latitude,
                    'longitude'       => $k->longitude,
                    'gambar_url'      => $k->gambar_url,
                    'jumlah_pedagang' => $k->pedagangs_count,
                ]),
            ];
            return $this->success($result, 'Detail pasar berhasil diambil');
        } catch (\Exception $e) {
            return $this->error('Terjadi kesalahan server', 500);
        }
    }
}
