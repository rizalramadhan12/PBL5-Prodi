<?php

namespace App\Http\Controllers;

use App\Models\PrestasiMahasiswa;
use Illuminate\Http\Request;

class PrestasiMahasiswaController extends Controller
{
    public function index()
    {
        $data = PrestasiMahasiswa::latest()->get();
        return view('prestasi-mahasiswa', compact('data'));
    }
}