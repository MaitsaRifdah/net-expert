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
            'jumlahGangguan' => Gangguan::count(),
            'jumlahAturan'   => Aturan::count(),
        ]);
    }
}
