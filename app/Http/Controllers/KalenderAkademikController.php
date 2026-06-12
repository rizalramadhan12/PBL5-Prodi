<?php
namespace App\Http\Controllers;
use App\Models\KalenderAkademik;

class KalenderAkademikController extends Controller
{
    public function index()
    {
        $tahunList = KalenderAkademik::select('tahun_akademik')->distinct()->orderBy('tahun_akademik', 'desc')->pluck('tahun_akademik');
        $items = KalenderAkademik::orderBy('tanggal_mulai')->get()->groupBy('tahun_akademik');
        return view('kalender_akademik', compact('items', 'tahunList'));
    }
}
