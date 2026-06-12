<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Akreditasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminAkreditasiController extends Controller
{
    public function index() { return view('admin.akreditasi.index', ['items' => Akreditasi::orderBy('tahun', 'desc')->get()]); }
    public function create() { return view('admin.akreditasi.create'); }
    public function store(Request $request) {
        $request->validate(['nama_lembaga' => 'required|string|max:255', 'nilai' => 'required|string|max:50', 'tahun' => 'required|string|max:10', 'berlaku_sampai' => 'nullable|date', 'sertifikat' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120']);
        $data = $request->only(['nama_lembaga', 'nilai', 'tahun', 'berlaku_sampai']);
        if ($request->hasFile('sertifikat')) $data['sertifikat'] = $request->file('sertifikat')->store('akreditasi', 'public');
        Akreditasi::create($data);
        return redirect()->route('admin.akreditasi.index')->with('success', 'Data berhasil ditambahkan.');
    }
    public function edit($id) { return view('admin.akreditasi.edit', ['item' => Akreditasi::findOrFail($id)]); }
    public function update(Request $request, $id) {
        $request->validate(['nama_lembaga' => 'required|string|max:255', 'nilai' => 'required|string|max:50', 'tahun' => 'required|string|max:10', 'berlaku_sampai' => 'nullable|date', 'sertifikat' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120']);
        $item = Akreditasi::findOrFail($id);
        $data = $request->only(['nama_lembaga', 'nilai', 'tahun', 'berlaku_sampai']);
        if ($request->hasFile('sertifikat')) { if ($item->sertifikat) Storage::disk('public')->delete($item->sertifikat); $data['sertifikat'] = $request->file('sertifikat')->store('akreditasi', 'public'); }
        $item->update($data);
        return redirect()->route('admin.akreditasi.index')->with('success', 'Data berhasil diperbarui.');
    }
    public function destroy($id) {
        $item = Akreditasi::findOrFail($id);
        if ($item->sertifikat) Storage::disk('public')->delete($item->sertifikat);
        $item->delete();
        return redirect()->route('admin.akreditasi.index')->with('success', 'Data berhasil dihapus.');
    }
}
