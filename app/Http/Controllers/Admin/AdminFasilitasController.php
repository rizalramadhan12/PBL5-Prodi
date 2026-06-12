<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminFasilitasController extends Controller
{
    public function index() { return view('admin.fasilitas.index', ['items' => Fasilitas::orderBy('urutan')->orderBy('id')->get()]); }
    public function create() { return view('admin.fasilitas.create'); }
    public function store(Request $request) {
        $request->validate(['nama' => 'required|string|max:255', 'deskripsi' => 'nullable|string', 'image' => 'nullable|image|max:4096', 'urutan' => 'nullable|integer']);
        $data = $request->only(['nama', 'deskripsi', 'urutan']);
        if ($request->hasFile('image')) $data['image'] = $request->file('image')->store('fasilitas', 'public');
        Fasilitas::create($data);
        return redirect()->route('admin.fasilitas.index')->with('success', 'Data berhasil ditambahkan.');
    }
    public function edit($id) { return view('admin.fasilitas.edit', ['item' => Fasilitas::findOrFail($id)]); }
    public function update(Request $request, $id) {
        $request->validate(['nama' => 'required|string|max:255', 'deskripsi' => 'nullable|string', 'image' => 'nullable|image|max:4096', 'urutan' => 'nullable|integer']);
        $item = Fasilitas::findOrFail($id);
        $data = $request->only(['nama', 'deskripsi', 'urutan']);
        if ($request->hasFile('image')) { if ($item->image) Storage::disk('public')->delete($item->image); $data['image'] = $request->file('image')->store('fasilitas', 'public'); }
        $item->update($data);
        return redirect()->route('admin.fasilitas.index')->with('success', 'Data berhasil diperbarui.');
    }
    public function destroy($id) {
        $item = Fasilitas::findOrFail($id);
        if ($item->image) Storage::disk('public')->delete($item->image);
        $item->delete();
        return redirect()->route('admin.fasilitas.index')->with('success', 'Data berhasil dihapus.');
    }
}
