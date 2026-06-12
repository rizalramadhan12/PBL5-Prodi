<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminDosenController extends Controller
{
    public function index()
    {
        $dosens = Dosen::orderBy('urutan')->orderBy('id')->get();
        return view('admin.dosen.index', compact('dosens'));
    }

    public function create()
    {
        return view('admin.dosen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'   => 'required|string|max:255',
            'nip'    => 'nullable|string|max:50',
            'image'  => 'nullable|mimes:jpg,jpeg,png,webp|max:10240',
            'urutan' => 'nullable|integer',
        ]);

        $data = $request->only(['nama', 'nip', 'urutan']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('dosen', 'public');
        }

        Dosen::create($data);

        return redirect()->route('admin.dosen.index')->with('success', 'Dosen berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $dosen = Dosen::findOrFail($id);
        return view('admin.dosen.edit', compact('dosen'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'   => 'required|string|max:255',
            'nip'    => 'nullable|string|max:50',
            'image'  => 'nullable|mimes:jpg,jpeg,png,webp|max:10240',
            'urutan' => 'nullable|integer',
        ]);

        $dosen = Dosen::findOrFail($id);
        $data  = $request->only(['nama', 'nip', 'urutan']);

        if ($request->hasFile('image')) {
            if ($dosen->image) Storage::disk('public')->delete($dosen->image);
            $data['image'] = $request->file('image')->store('dosen', 'public');
        }

        $dosen->update($data);

        return redirect()->route('admin.dosen.index')->with('success', 'Dosen berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $dosen = Dosen::findOrFail($id);
        if ($dosen->image) Storage::disk('public')->delete($dosen->image);
        $dosen->delete();

        return redirect()->route('admin.dosen.index')->with('success', 'Dosen berhasil dihapus.');
    }
}