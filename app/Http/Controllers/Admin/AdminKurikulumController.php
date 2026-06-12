<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Kurikulum;
use Illuminate\Http\Request;

class AdminKurikulumController extends Controller
{
    public function index() { return view('admin.kurikulum.index', ['items' => Kurikulum::orderBy('semester')->orderBy('kode_mk')->get()]); }
    public function create() { return view('admin.kurikulum.create'); }
    public function store(Request $request) {
        $request->validate(['kode_mk' => 'required|string|max:20|unique:kurikulums', 'nama_mk' => 'required|string|max:255', 'sks' => 'required|integer|min:1|max:6', 'semester' => 'required|integer|min:1|max:8', 'kelompok' => 'nullable|string|max:100']);
        Kurikulum::create($request->only(['kode_mk', 'nama_mk', 'sks', 'semester', 'kelompok']));
        return redirect()->route('admin.kurikulum.index')->with('success', 'Data berhasil ditambahkan.');
    }
    public function edit($id) { return view('admin.kurikulum.edit', ['item' => Kurikulum::findOrFail($id)]); }
    public function update(Request $request, $id) {
        $request->validate(['kode_mk' => 'required|string|max:20|unique:kurikulums,kode_mk,'.$id, 'nama_mk' => 'required|string|max:255', 'sks' => 'required|integer|min:1|max:6', 'semester' => 'required|integer|min:1|max:8', 'kelompok' => 'nullable|string|max:100']);
        Kurikulum::findOrFail($id)->update($request->only(['kode_mk', 'nama_mk', 'sks', 'semester', 'kelompok']));
        return redirect()->route('admin.kurikulum.index')->with('success', 'Data berhasil diperbarui.');
    }
    public function destroy($id) { Kurikulum::findOrFail($id)->delete(); return redirect()->route('admin.kurikulum.index')->with('success', 'Data berhasil dihapus.'); }
}
