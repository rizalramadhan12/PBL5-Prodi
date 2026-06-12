<?php
namespace App\Http\Controllers;
use App\Models\Beasiswa;

class BeasiswaController extends Controller
{
    public function index()
    {
        $aktif    = Beasiswa::where('aktif', true)->orderBy('created_at', 'desc')->get();
        $nonAktif = Beasiswa::where('aktif', false)->orderBy('created_at', 'desc')->get();
        return view('informasi_beasiswa', compact('aktif', 'nonAktif'));
    }
}
