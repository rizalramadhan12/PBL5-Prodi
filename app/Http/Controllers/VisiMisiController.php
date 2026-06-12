<?php

namespace App\Http\Controllers;

use App\Models\KontenStatis;

class VisiMisiController extends Controller
{
    public function index()
    {
        $visi = KontenStatis::getValue('visi', '-');
        $misi = KontenStatis::getValue('misi', '-');
        return view('visi_misi', compact('visi', 'misi'));
    }
}