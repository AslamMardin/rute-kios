<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pasar;
use App\Models\Kios;
use App\Models\Pedagang;
use App\Models\Barang;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'total_pasar'    => Pasar::count(),
            'total_kios'     => Kios::count(),
            'total_pedagang' => Pedagang::count(),
            'total_barang'   => Barang::count(),
        ];

        return view('admin.dashboard', compact('data'));
    }
}
