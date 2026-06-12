<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlpAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPlpAdminController extends Controller
{
    public function index()
    {
        $data = PlpAdmin::orderBy('kategori')->orderBy('urutan')->orderBy('id')->get();
        return view('admin.plp_admin.index', compact('data'));
    }

    public function create()
    {
        return view('admin.plp_admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'nip'      => 'nullable|string|max:50',
            'kategori' => 'required|in:plp,admin',
            'image'    => 'nullable|image|max:2048',
            'urutan'   => 'nullable|integer',
        ]);

        $data = $request->only(['nama', 'nip', 'kategori', 'urutan']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('plp_admin', 'public');
        }

        PlpAdmin::create($data);

        return redirect()->route('admin.plp-admin.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $item = PlpAdmin::findOrFail($id);
        return view('admin.plp_admin.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'nip'      => 'nullable|string|max:50',
            'kategori' => 'required|in:plp,admin',
            'image'    => 'nullable|image|max:2048',
            'urutan'   => 'nullable|integer',
        ]);

        $item = PlpAdmin::findOrFail($id);
        $data = $request->only(['nama', 'nip', 'kategori', 'urutan']);

        if ($request->hasFile('image')) {
            if ($item->image) Storage::disk('public')->delete($item->image);
            $data['image'] = $request->file('image')->store('plp_admin', 'public');
        }

        $item->update($data);

        return redirect()->route('admin.plp-admin.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = PlpAdmin::findOrFail($id);
        if ($item->image) Storage::disk('public')->delete($item->image);
        $item->delete();

        return redirect()->route('admin.plp-admin.index')->with('success', 'Data berhasil dihapus.');
    }
}