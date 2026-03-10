<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BarangApiController extends Controller
{
    private function success($data, string $message = 'Berhasil'): JsonResponse
    {
        return response()->json(['success' => true, 'message' => $message, 'data' => $data]);
    }

    private function error(string $message, int $code = 404): JsonResponse
    {
        return response()->json(['success' => false, 'message' => $message, 'data' => null], $code);
    }

    public function index(Request $request): JsonResponse
    {
        try {
            $query = Barang::with('pedagang.kios.pasar');

            if ($request->filled('kategori')) {
                $query->where('kategori', $request->kategori);
            }

            $barangs = $query->latest()->get()->map(fn($b) => $this->formatBarang($b));
            return $this->success($barangs, 'Data barang berhasil diambil');
        } catch (\Exception $e) {
            return $this->error('Terjadi kesalahan server', 500);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $barang = Barang::with('pedagang.kios.pasar')->find($id);

            if (!$barang) {
                return $this->error('Barang tidak ditemukan');
            }

            return $this->success($this->formatBarang($barang), 'Detail barang berhasil diambil');
        } catch (\Exception $e) {
            return $this->error('Terjadi kesalahan server', 500);
        }
    }

    public function search(Request $request): JsonResponse
    {
        try {
            $keyword = $request->get('q', '');

            if (empty($keyword)) {
                return $this->error('Parameter pencarian (q) diperlukan', 422);
            }

            $barangs = Barang::with('pedagang.kios.pasar')
                ->where(function ($q) use ($keyword) {
                    $q->where('nama_barang', 'like', "%{$keyword}%")
                      ->orWhere('kategori',   'like', "%{$keyword}%");
                })
                ->latest()
                ->get()
                ->map(fn($b) => $this->formatBarang($b));

            return $this->success($barangs, count($barangs) . ' barang ditemukan');
        } catch (\Exception $e) {
            return $this->error('Terjadi kesalahan server', 500);
        }
    }

    private function formatBarang(Barang $b): array
    {
        return [
            'id'             => $b->id,
            'nama_barang'    => $b->nama_barang,
            'kategori'       => $b->kategori,
            'harga'          => $b->harga,
            'satuan'         => $b->satuan,
            'stok'           => $b->stok,
            'gambar_url'     => $b->gambar_url,
            'pedagang_id'    => $b->pedagang_id,
            'nama_pedagang'  => $b->pedagang?->nama_pedagang,
            'no_telepon'     => $b->pedagang?->no_telepon,
            'nama_kios'      => $b->pedagang?->kios?->nama_kios,
            'nama_pasar'     => $b->pedagang?->kios?->pasar?->nama_pasar,
            'latitude'       => $b->pedagang?->kios?->latitude,
            'longitude'      => $b->pedagang?->kios?->longitude,
            'created_at'     => $b->created_at,
        ];
    }
}
