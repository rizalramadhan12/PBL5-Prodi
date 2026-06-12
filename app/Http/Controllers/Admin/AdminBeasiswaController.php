<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Beasiswa;
use Illuminate\Http\Request;

class AdminBeasiswaController extends Controller
{
    public function index() { return view('admin.beasiswa.index', ['items' => Beasiswa::orderBy('aktif', 'desc')->orderBy('created_at', 'desc')->get()]); }
    public function create() { return view('admin.beasiswa.create'); }
    public function store(Request $request) {
        $request->validate(['nama_beasiswa' => 'required|string|max:255', 'penyelenggara' => 'required|string|max:255', 'deskripsi' => 'nullable|string', 'persyaratan' => 'nullable|string', 'batas_pendaftaran' => 'nullable|date', 'link_pendaftaran' => 'nullable|url|max:500', 'aktif' => 'boolean']);
        Beasiswa::create(array_merge($request->only(['nama_beasiswa', 'penyelenggara', 'deskripsi', 'persyaratan', 'batas_pendaftaran', 'link_pendaftaran']), ['aktif' => $request->boolean('aktif')]));
        return redirect()->route('admin.beasiswa.index')->with('success', 'Data berhasil ditambahkan.');
    }
    public function edit($id) { return view('admin.beasiswa.edit', ['item' => Beasiswa::findOrFail($id)]); }
    public function update(Request $request, $id) {
        $request->validate(['nama_beasiswa' => 'required|string|max:255', 'penyelenggara' => 'required|string|max:255', 'deskripsi' => 'nullable|string', 'persyaratan' => 'nullable|string', 'batas_pendaftaran' => 'nullable|date', 'link_pendaftaran' => 'nullable|url|max:500']);
        Beasiswa::findOrFail($id)->update(array_merge($request->only(['nama_beasiswa', 'penyelenggara', 'deskripsi', 'persyaratan', 'batas_pendaftaran', 'link_pendaftaran']), ['aktif' => $request->boolean('aktif')]));
        return redirect()->route('admin.beasiswa.index')->with('success', 'Data berhasil diperbarui.');
    }
    public function destroy($id) { Beasiswa::findOrFail($id)->delete(); return redirect()->route('admin.beasiswa.index')->with('success', 'Data berhasil dihapus.'); }
}
