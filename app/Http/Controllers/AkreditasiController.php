<?php
namespace App\Http\Controllers;
use App\Models\Akreditasi;

class AkreditasiController extends Controller
{
    public function index()
    {
        $items = Akreditasi::orderBy('tahun', 'desc')->get();
        return view('akreditasi', compact('items'));
    }
}
