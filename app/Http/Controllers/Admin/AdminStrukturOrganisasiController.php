<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\StrukturOrganisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminStrukturOrganisasiController extends Controller
{
    public function index() {
        $items = StrukturOrganisasi::orderBy('urutan')->orderBy('id')->get();
        return view('admin.struktur_organisasi.index', compact('items'));
    }
    public function create() { return view('admin.struktur_organisasi.create'); }
    public function store(Request $request) {
        $request->validate(['nama' => 'required|string|max:255', 'jabatan' => 'required|string|max:255', 'image' => 'nullable|image|max:2048', 'urutan' => 'nullable|integer']);
        $data = $request->only(['nama', 'jabatan', 'urutan']);
        if ($request->hasFile('image')) $data['image'] = $request->file('image')->store('struktur_organisasi', 'public');
        StrukturOrganisasi::create($data);
        return redirect()->route('admin.struktur-organisasi.index')->with('success', 'Data berhasil ditambahkan.');
    }
    public function edit($id) { return view('admin.struktur_organisasi.edit', ['item' => StrukturOrganisasi::findOrFail($id)]); }
    public function update(Request $request, $id) {
        $request->validate(['nama' => 'required|string|max:255', 'jabatan' => 'required|string|max:255', 'image' => 'nullable|image|max:2048', 'urutan' => 'nullable|integer']);
        $item = StrukturOrganisasi::findOrFail($id);
        $data = $request->only(['nama', 'jabatan', 'urutan']);
        if ($request->hasFile('image')) { if ($item->image) Storage::disk('public')->delete($item->image); $data['image'] = $request->file('image')->store('struktur_organisasi', 'public'); }
        $item->update($data);
        return redirect()->route('admin.struktur-organisasi.index')->with('success', 'Data berhasil diperbarui.');
    }
    public function destroy($id) {
        $item = StrukturOrganisasi::findOrFail($id);
        if ($item->image) Storage::disk('public')->delete($item->image);
        $item->delete();
        return redirect()->route('admin.struktur-organisasi.index')->with('success', 'Data berhasil dihapus.');
    }
}
