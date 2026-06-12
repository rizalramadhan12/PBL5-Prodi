<?php
namespace App\Http\Controllers;
use App\Models\Fasilitas;

class FasilitasController extends Controller
{
    public function index()
    {
        $items = Fasilitas::orderBy('urutan')->orderBy('id')->get();
        return view('fasilitas_lab_kimia', compact('items'));
    }
}
