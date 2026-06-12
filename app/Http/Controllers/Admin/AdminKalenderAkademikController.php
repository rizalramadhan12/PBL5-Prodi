<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\KalenderAkademik;
use Illuminate\Http\Request;

class AdminKalenderAkademikController extends Controller
{
    public function index() { return view('admin.kalender_akademik.index', ['items' => KalenderAkademik::orderBy('tanggal_mulai')->get()]); }
    public function create() { return view('admin.kalender_akademik.create'); }
    public function store(Request $request) {
        $request->validate(['tahun_akademik' => 'required|string|max:20', 'kegiatan' => 'required|string|max:255', 'tanggal_mulai' => 'required|date', 'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai', 'keterangan' => 'nullable|string|max:255', 'urutan' => 'nullable|integer']);
        KalenderAkademik::create($request->only(['tahun_akademik', 'kegiatan', 'tanggal_mulai', 'tanggal_selesai', 'keterangan', 'urutan']));
        return redirect()->route('admin.kalender-akademik.index')->with('success', 'Data berhasil ditambahkan.');
    }
    public function edit($id) { return view('admin.kalender_akademik.edit', ['item' => KalenderAkademik::findOrFail($id)]); }
    public function update(Request $request, $id) {
        $request->validate(['tahun_akademik' => 'required|string|max:20', 'kegiatan' => 'required|string|max:255', 'tanggal_mulai' => 'required|date', 'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai', 'keterangan' => 'nullable|string|max:255', 'urutan' => 'nullable|integer']);
        KalenderAkademik::findOrFail($id)->update($request->only(['tahun_akademik', 'kegiatan', 'tanggal_mulai', 'tanggal_selesai', 'keterangan', 'urutan']));
        return redirect()->route('admin.kalender-akademik.index')->with('success', 'Data berhasil diperbarui.');
    }
    public function destroy($id) { KalenderAkademik::findOrFail($id)->delete(); return redirect()->route('admin.kalender-akademik.index')->with('success', 'Data berhasil dihapus.'); }
}
