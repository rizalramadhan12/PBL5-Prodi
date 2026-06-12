<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KontenStatis;
use Illuminate\Http\Request;

class AdminKontenStatisController extends Controller
{
    // Halaman edit visi misi
    public function visiMisi()
    {
        $visi  = KontenStatis::getValue('visi',  'Terwujudnya program studi yang profesional, berkualitas memiliki keunggulan komparatif dan kompetitif untuk menghasilkan lulusan yang berkualitas.');
        $misi  = KontenStatis::getValue('misi',  'Menyelenggarakan pendidikan vokasi bidang teknologi Hasil Perkebunan dengan mengembangkan dan mendayagunakan ilmu pengetahuan dan teknologi (IPTEK) untuk meningkatkan kualitas sumberdaya manusia (SDM).');
        return view('admin.konten_statis.visi_misi', compact('visi', 'misi'));
    }

    public function updateVisiMisi(Request $request)
    {
        $request->validate([
            'visi'   => 'required|string',
            'misi'   => 'required|string',
        ]);

        foreach (['visi', 'misi',] as $key) {
            KontenStatis::updateOrCreate(['key' => $key], ['value' => $request->input($key)]);
        }

        return redirect()->route('admin.konten.visi-misi')->with('success', 'Visi & Misi berhasil diperbarui.');
    }

    // Halaman edit sejarah
    public function sejarah()
    {
        $konten = KontenStatis::getValue('sejarah_paragraf', 'Sejarah Prodi Teknologi Hasil Perkebunan (THP) di Politani Samarinda berawal dari kebutuhan SDM terampil di sektor perkebunan...');
        return view('admin.konten_statis.sejarah', compact('konten'));
    }

    public function updateSejarah(Request $request)
    {
        $request->validate(['konten' => 'required|string']);
        KontenStatis::updateOrCreate(['key' => 'sejarah_paragraf'], ['value' => $request->input('konten')]);
        return redirect()->route('admin.konten.sejarah')->with('success', 'Konten sejarah berhasil diperbarui.');
    }

    // Halaman edit kontak / info umum
    public function kontak()
    {
        $fields = ['alamat', 'telepon', 'email', 'jam_operasional'];
        $data   = [];
        foreach ($fields as $f) {
            $data[$f] = KontenStatis::getValue($f, '');
        }
        return view('admin.konten_statis.kontak', compact('data'));
    }

    public function updateKontak(Request $request)
    {
        $request->validate([
            'alamat'         => 'required|string',
            'telepon'        => 'required|string|max:100',
            'email'          => 'required|string|max:100',
            'jam_operasional'=> 'required|string|max:100',
        ]);

        foreach (['alamat', 'telepon', 'email', 'jam_operasional'] as $key) {
            KontenStatis::updateOrCreate(['key' => $key], ['value' => $request->input($key)]);
        }

        return redirect()->route('admin.konten.kontak')->with('success', 'Info kontak berhasil diperbarui.');
    }
}
