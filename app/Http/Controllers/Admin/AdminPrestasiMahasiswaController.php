<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PrestasiMahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPrestasiMahasiswaController extends Controller
{
    public function index()
    {
        $data = PrestasiMahasiswa::latest()->get();
        return view('admin.prestasi-mahasiswa.index', compact('data'));
    }

    public function create()
    {
        return view('admin.prestasi-mahasiswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_mahasiswa' => 'required|string|max:255',
            'judul_prestasi' => 'required|string|max:255',
            'tingkat'        => 'required|string',
            'penghargaan'    => 'required|string|max:255',
            'tahun'          => 'required|digits:4',
            'penyelenggara'  => 'nullable|string|max:255',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('prestasi-mahasiswa', 'public');
        }

        PrestasiMahasiswa::create([
            'nama_mahasiswa' => $request->nama_mahasiswa,
            'judul_prestasi' => $request->judul_prestasi,
            'tingkat'        => $request->tingkat,
            'penghargaan'    => $request->penghargaan,
            'tahun'          => $request->tahun,
            'penyelenggara'  => $request->penyelenggara,
            'image'          => $imagePath,
        ]);

        return redirect()->route('admin.prestasi-mahasiswa.index')->with('success', 'Prestasi mahasiswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $item = PrestasiMahasiswa::findOrFail($id);
        return view('admin.prestasi-mahasiswa.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = PrestasiMahasiswa::findOrFail($id);

        $request->validate([
            'nama_mahasiswa' => 'required|string|max:255',
            'judul_prestasi' => 'required|string|max:255',
            'tingkat'        => 'required|string',
            'penghargaan'    => 'required|string|max:255',
            'tahun'          => 'required|digits:4',
            'penyelenggara'  => 'nullable|string|max:255',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = $item->image;
        if ($request->hasFile('image')) {
            if ($imagePath) Storage::disk('public')->delete($imagePath);
            $imagePath = $request->file('image')->store('prestasi-mahasiswa', 'public');
        }

        $item->update([
            'nama_mahasiswa' => $request->nama_mahasiswa,
            'judul_prestasi' => $request->judul_prestasi,
            'tingkat'        => $request->tingkat,
            'penghargaan'    => $request->penghargaan,
            'tahun'          => $request->tahun,
            'penyelenggara'  => $request->penyelenggara,
            'image'          => $imagePath,
        ]);

        return redirect()->route('admin.prestasi-mahasiswa.index')->with('success', 'Prestasi mahasiswa berhasil diubah.');
    }

    public function destroy($id)
    {
        $item = PrestasiMahasiswa::findOrFail($id);
        if ($item->image) Storage::disk('public')->delete($item->image);
        $item->delete();

        return redirect()->route('admin.prestasi-mahasiswa.index')->with('success', 'Prestasi mahasiswa berhasil dihapus.');
    }
}