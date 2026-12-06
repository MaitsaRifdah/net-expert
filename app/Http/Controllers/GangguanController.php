<?php

namespace App\Http\Controllers;

use App\Models\Gangguan;

class GangguanController extends Controller
{
    public function index()
    {
        return view('gangguan.index', [
            'gangguan' => Gangguan::where('akhir', true)->get()->sortBy('kode', SORT_NATURAL)->values(),
        ]);
    }
}
