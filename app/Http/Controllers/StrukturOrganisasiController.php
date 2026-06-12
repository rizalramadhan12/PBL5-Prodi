<?php
namespace App\Http\Controllers;
use App\Models\StrukturOrganisasi;

class StrukturOrganisasiController extends Controller
{
    public function index()
    {
        $items = StrukturOrganisasi::orderBy('urutan')->orderBy('id')->get();
        return view('struktur_organisasi', compact('items'));
    }
}
