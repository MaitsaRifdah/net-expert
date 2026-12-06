<?php

namespace App\Http\Controllers;

use App\Models\Aturan;
use App\Models\Gangguan;
use App\Models\Gejala;

class BerandaController extends Controller
{
    public function index()
    {
        return view('beranda', [
            'jumlahGejala'   => Gejala::count(),
            'jumlahGangguan' => Gangguan::where('akhir', true)->count(),
            'jumlahAturan'   => Aturan::count(),
        ]);
    }
}
