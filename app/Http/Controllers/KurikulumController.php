<?php
namespace App\Http\Controllers;
use App\Models\Kurikulum;

class KurikulumController extends Controller
{
    public function index()
    {
        $items = Kurikulum::orderBy('semester')->orderBy('kode_mk')->get()->groupBy('semester');
        return view('kurikulum', compact('items'));
    }
}
