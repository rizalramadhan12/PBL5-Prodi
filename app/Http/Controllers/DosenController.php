<?php
namespace App\Http\Controllers;
use App\Models\Dosen;

class DosenController extends Controller
{
    public function index()
    {
        $dosens = Dosen::orderBy('urutan')->orderBy('id')->get();
        return view('dosen', compact('dosens'));
    }
}
