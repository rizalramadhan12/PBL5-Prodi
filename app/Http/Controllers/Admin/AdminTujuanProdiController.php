<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TujuanProdi;
use App\Models\SasaranStrategi;
use Illuminate\Http\Request;

class AdminTujuanProdiController extends Controller
{
    public function index() {
        $tujuans          = TujuanProdi::all();
        $sasaranStrategis = SasaranStrategi::all();
        return view('admin.tujuan_prodi.index', compact('tujuans', 'sasaranStrategis'));
    }

    // ── Tujuan ──
    public function storeTujuan(Request $request) {
        $request->validate(['isi' => 'required|string']);
        TujuanProdi::create($request->only('isi'));
        return back()->with('success', 'Tujuan berhasil ditambahkan.');
    }
    public function updateTujuan(Request $request, TujuanProdi $tujuan) {
        $request->validate(['isi' => 'required|string']);
        $tujuan->update($request->only('isi'));
        return back()->with('success', 'Tujuan berhasil diperbarui.');
    }
    public function destroyTujuan(TujuanProdi $tujuan) {
        $tujuan->delete();
        return back()->with('success', 'Tujuan berhasil dihapus.');
    }

    // ── Sasaran & Strategi ──
    public function storeSasaranStrategi(Request $request) {
        $request->validate(['isi' => 'required|string']);
        SasaranStrategi::create($request->only('isi'));
        return back()->with('success', 'Sasaran & Strategi berhasil ditambahkan.');
    }
    public function updateSasaranStrategi(Request $request, SasaranStrategi $sasaranStrategi) {
        $request->validate(['isi' => 'required|string']);
        $sasaranStrategi->update($request->only('isi'));
        return back()->with('success', 'Sasaran & Strategi berhasil diperbarui.');
    }
    public function destroySasaranStrategi(SasaranStrategi $sasaranStrategi) {
        $sasaranStrategi->delete();
        return back()->with('success', 'Sasaran & Strategi berhasil dihapus.');
    }
}