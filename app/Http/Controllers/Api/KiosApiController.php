<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kios;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KiosApiController extends Controller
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
            $kios = Kios::with('pasar')->latest()->get()->map(fn($k) => $this->formatKios($k));
            return $this->success($kios, 'Data kios berhasil diambil');
        } catch (\Exception $e) {
            return $this->error('Terjadi kesalahan server', 500);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $kios = Kios::with(['pasar', 'pedagangs.barangs'])->find($id);

            if (!$kios) {
                return $this->error('Kios tidak ditemukan');
            }

            $result = array_merge($this->formatKios($kios), [
                'pedagangs' => $kios->pedagangs->map(fn($p) => [
                    'id'            => $p->id,
                    'nama_pedagang' => $p->nama_pedagang,
                    'no_telepon'    => $p->no_telepon,
                    'foto_url'      => $p->foto_url,
                    'jumlah_barang' => $p->barangs->count(),
                ]),
            ]);

            return $this->success($result, 'Detail kios berhasil diambil');
        } catch (\Exception $e) {
            return $this->error('Terjadi kesalahan server', 500);
        }
    }

    public function byPasar(int $pasarId): JsonResponse
    {
        try {
            $kios = Kios::with('pasar')
                ->where('pasar_id', $pasarId)
                ->latest()
                ->get()
                ->map(fn($k) => $this->formatKios($k));

            return $this->success($kios, 'Data kios berhasil diambil');
        } catch (\Exception $e) {
            return $this->error('Terjadi kesalahan server', 500);
        }
    }

    private function formatKios(Kios $kios): array
    {
        return [
            'id'          => $kios->id,
            'pasar_id'    => $kios->pasar_id,
            'nama_pasar'  => $kios->pasar?->nama_pasar,
            'nama_kios'   => $kios->nama_kios,
            'nomor_kios'  => $kios->nomor_kios,
            'latitude'    => $kios->latitude,
            'longitude'   => $kios->longitude,
            'gambar_url'  => $kios->gambar_url,
            'created_at'  => $kios->created_at,
        ];
    }
}
