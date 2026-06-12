<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAkunController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\OutputLulusanController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AlasanController;
use App\Http\Controllers\Admin\AdminBeritaController;
use App\Http\Controllers\Admin\AlasanBannerController;
use App\Http\Controllers\Admin\AdminOutputLulusanController;
use App\Http\Controllers\Admin\AdminDosenController;
use App\Http\Controllers\Admin\AdminPlpAdminController;
use App\Http\Controllers\Admin\AdminKontenStatisController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\PlpAdminController;
use App\Http\Controllers\StrukturOrganisasiController;
use App\Http\Controllers\AkreditasiController;
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\KalenderAkademikController;
use App\Http\Controllers\KurikulumController;
use App\Http\Controllers\BeasiswaController;
use App\Http\Controllers\PrestasiMahasiswaController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\AdminStrukturOrganisasiController;
use App\Http\Controllers\Admin\AdminAkreditasiController;
use App\Http\Controllers\Admin\AdminFasilitasController;
use App\Http\Controllers\Admin\AdminKalenderAkademikController;
use App\Http\Controllers\Admin\AdminKurikulumController;
use App\Http\Controllers\Admin\AdminBeasiswaController;
use App\Http\Controllers\Admin\AdminPrestasiMahasiswaController;
use App\Http\Controllers\Admin\AdminTujuanProdiController;

// ─── Public / Landing ─────────────────────────────────────────────────────────
Route::get('/', [IndexController::class, 'index']);
Route::get('/berita/{id}', [IndexController::class, 'beritaDetail'])->name('berita-detail');
Route::get('/berita-lainnya', [IndexController::class, 'beritaLainnya'])->name('berita-lainnya');
Route::get('/output-lulusan/{id}', [IndexController::class, 'outputLulusanDetail'])->name('output-lulusan-detail');
Route::get('/output-lulusan', [OutputLulusanController::class, 'index'])->name('output-lulusan.index');

Route::get('/visi-misi', [App\Http\Controllers\VisiMisiController::class, 'index'])->name('visi-misi');
Route::get('/dosen', [DosenController::class, 'index'])->name('dosen');
Route::get('/plp-admin', [PlpAdminController::class, 'index'])->name('plp-admin');
Route::get('/fasilitas/lab-kimia', [FasilitasController::class, 'index'])->name('lab-kimia');
Route::get('/akreditasi', [AkreditasiController::class, 'index'])->name('akreditasi');
Route::get('/struktur-organisasi', [StrukturOrganisasiController::class, 'index'])->name('struktur-organisasi');
Route::get('/kalender-akademik', [KalenderAkademikController::class, 'index'])->name('kalender-akademik');
Route::get('/kurikulum', [KurikulumController::class, 'index'])->name('kurikulum');
Route::get('/informasi-beasiswa', [BeasiswaController::class, 'index'])->name('informasi-beasiswa');
Route::get('/prestasi-mahasiswa', [PrestasiMahasiswaController::class, 'index'])->name('prestasi-mahasiswa');

// ─── Auth ──────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');

    Route::get('/lupa-password', function () {
        return view('auth.forgot-password');
    })->name('password.request');
});

Route::post('/lupa-password', function (\Illuminate\Http\Request $request) {
    $user = \App\Models\User::where('email', $request->email)->first();
    if (!$user) {
        return redirect()->route('password.request')->with('error', 'Email tidak ditemukan.');
    }
    session(['email_verified' => $user->email]);
    return redirect()->route('password.request');
})->name('password.request.submit');

Route::post('/lupa-password/reset', function (\Illuminate\Http\Request $request) {
    if (!session('email_verified') || session('email_verified') !== $request->email) {
        return redirect()->route('password.request')->with('error', 'Sesi tidak valid. Ulangi verifikasi email.');
    }

    $request->validate([
        'password' => 'required|min:6|confirmed',
    ]);

    \App\Models\User::where('email', $request->email)->update([
        'password' => \Illuminate\Support\Facades\Hash::make($request->password),
    ]);

    session()->forget('email_verified');
    return redirect()->route('login')->with('success', 'Password berhasil direset. Silakan login.');
})->name('password.reset.submit');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ─── Admin (requires authentication) ──────────────────────────────────────────
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [AdminController::class, 'index'])->name('index');

    // Alasan
    Route::get('/alasan', [AlasanController::class, 'index'])->name('alasan.index');
    Route::get('/alasan/create', [AlasanController::class, 'create'])->name('alasan.create');
    Route::post('/alasan/create', [AlasanController::class, 'store'])->name('alasan.store');
    Route::get('/alasan/edit/{id}', [AlasanController::class, 'edit'])->name('alasan.edit');
    Route::put('/alasan/update/{id}', [AlasanController::class, 'update'])->name('alasan.update');
    Route::delete('/alasan/delete/{id}', [AlasanController::class, 'destroy'])->name('alasan.delete');

    // Alasan Banner
    Route::get('/alasan-banner', [AlasanBannerController::class, 'index'])->name('alasan-banner.index');
    Route::get('/alasan-banner/edit/{id}', [AlasanBannerController::class, 'edit'])->name('alasan-banner.edit');
    Route::put('/alasan-banner/update/{id}', [AlasanBannerController::class, 'update'])->name('alasan-banner.update');

    // Berita
    Route::get('/berita', [AdminBeritaController::class, 'index'])->name('berita.index');
    Route::get('/berita/create', [AdminBeritaController::class, 'create'])->name('berita.create');
    Route::post('/berita/store', [AdminBeritaController::class, 'store'])->name('berita.store');
    Route::get('/berita/edit/{id}', [AdminBeritaController::class, 'edit'])->name('berita.edit');
    Route::put('/berita/update/{id}', [AdminBeritaController::class, 'update'])->name('berita.update');
    Route::delete('/berita/delete/{id}', [AdminBeritaController::class, 'delete'])->name('berita.delete');

    // Output Lulusan
    Route::get('/output-lulusan', [AdminOutputLulusanController::class, 'index'])->name('output-lulusan.index');
    Route::get('/output-lulusan/create', [AdminOutputLulusanController::class, 'create'])->name('output-lulusan.create');
    Route::post('/output-lulusan/store', [AdminOutputLulusanController::class, 'store'])->name('output-lulusan.store');
    Route::get('/output-lulusan/edit/{id}', [AdminOutputLulusanController::class, 'edit'])->name('output-lulusan.edit');
    Route::put('/output-lulusan/update/{id}', [AdminOutputLulusanController::class, 'update'])->name('output-lulusan.update');
    Route::delete('/output-lulusan/delete/{id}', [AdminOutputLulusanController::class, 'delete'])->name('output-lulusan.delete');

    // Dosen
    Route::get('/dosen', [AdminDosenController::class, 'index'])->name('dosen.index');
    Route::get('/dosen/create', [AdminDosenController::class, 'create'])->name('dosen.create');
    Route::post('/dosen/store', [AdminDosenController::class, 'store'])->name('dosen.store');
    Route::get('/dosen/edit/{id}', [AdminDosenController::class, 'edit'])->name('dosen.edit');
    Route::put('/dosen/update/{id}', [AdminDosenController::class, 'update'])->name('dosen.update');
    Route::delete('/dosen/delete/{id}', [AdminDosenController::class, 'destroy'])->name('dosen.delete');

    // PLP & Admin
    Route::get('/plp-admin', [AdminPlpAdminController::class, 'index'])->name('plp-admin.index');
    Route::get('/plp-admin/create', [AdminPlpAdminController::class, 'create'])->name('plp-admin.create');
    Route::post('/plp-admin/store', [AdminPlpAdminController::class, 'store'])->name('plp-admin.store');
    Route::get('/plp-admin/edit/{id}', [AdminPlpAdminController::class, 'edit'])->name('plp-admin.edit');
    Route::put('/plp-admin/update/{id}', [AdminPlpAdminController::class, 'update'])->name('plp-admin.update');
    Route::delete('/plp-admin/delete/{id}', [AdminPlpAdminController::class, 'destroy'])->name('plp-admin.delete');

    // Konten Statis
    Route::get('/konten/visi-misi', [AdminKontenStatisController::class, 'visiMisi'])->name('konten.visi-misi');
    Route::put('/konten/visi-misi', [AdminKontenStatisController::class, 'updateVisiMisi'])->name('konten.visi-misi.update');
    Route::get('/konten/kontak', [AdminKontenStatisController::class, 'kontak'])->name('konten.kontak');
    Route::put('/konten/kontak', [AdminKontenStatisController::class, 'updateKontak'])->name('konten.kontak.update');

    // Struktur Organisasi
    Route::get('/struktur-organisasi', [AdminStrukturOrganisasiController::class, 'index'])->name('struktur-organisasi.index');
    Route::get('/struktur-organisasi/create', [AdminStrukturOrganisasiController::class, 'create'])->name('struktur-organisasi.create');
    Route::post('/struktur-organisasi/store', [AdminStrukturOrganisasiController::class, 'store'])->name('struktur-organisasi.store');
    Route::get('/struktur-organisasi/edit/{id}', [AdminStrukturOrganisasiController::class, 'edit'])->name('struktur-organisasi.edit');
    Route::put('/struktur-organisasi/update/{id}', [AdminStrukturOrganisasiController::class, 'update'])->name('struktur-organisasi.update');
    Route::delete('/struktur-organisasi/delete/{id}', [AdminStrukturOrganisasiController::class, 'destroy'])->name('struktur-organisasi.delete');

    // Akreditasi
    Route::get('/akreditasi', [AdminAkreditasiController::class, 'index'])->name('akreditasi.index');
    Route::get('/akreditasi/create', [AdminAkreditasiController::class, 'create'])->name('akreditasi.create');
    Route::post('/akreditasi/store', [AdminAkreditasiController::class, 'store'])->name('akreditasi.store');
    Route::get('/akreditasi/edit/{id}', [AdminAkreditasiController::class, 'edit'])->name('akreditasi.edit');
    Route::put('/akreditasi/update/{id}', [AdminAkreditasiController::class, 'update'])->name('akreditasi.update');
    Route::delete('/akreditasi/delete/{id}', [AdminAkreditasiController::class, 'destroy'])->name('akreditasi.delete');

    // Fasilitas
    Route::get('/fasilitas', [AdminFasilitasController::class, 'index'])->name('fasilitas.index');
    Route::get('/fasilitas/create', [AdminFasilitasController::class, 'create'])->name('fasilitas.create');
    Route::post('/fasilitas/store', [AdminFasilitasController::class, 'store'])->name('fasilitas.store');
    Route::get('/fasilitas/edit/{id}', [AdminFasilitasController::class, 'edit'])->name('fasilitas.edit');
    Route::put('/fasilitas/update/{id}', [AdminFasilitasController::class, 'update'])->name('fasilitas.update');
    Route::delete('/fasilitas/delete/{id}', [AdminFasilitasController::class, 'destroy'])->name('fasilitas.delete');

    // Kalender Akademik
    Route::get('/kalender-akademik', [AdminKalenderAkademikController::class, 'index'])->name('kalender-akademik.index');
    Route::get('/kalender-akademik/create', [AdminKalenderAkademikController::class, 'create'])->name('kalender-akademik.create');
    Route::post('/kalender-akademik/store', [AdminKalenderAkademikController::class, 'store'])->name('kalender-akademik.store');
    Route::get('/kalender-akademik/edit/{id}', [AdminKalenderAkademikController::class, 'edit'])->name('kalender-akademik.edit');
    Route::put('/kalender-akademik/update/{id}', [AdminKalenderAkademikController::class, 'update'])->name('kalender-akademik.update');
    Route::delete('/kalender-akademik/delete/{id}', [AdminKalenderAkademikController::class, 'destroy'])->name('kalender-akademik.delete');

    // Kurikulum
    Route::get('/kurikulum', [AdminKurikulumController::class, 'index'])->name('kurikulum.index');
    Route::get('/kurikulum/create', [AdminKurikulumController::class, 'create'])->name('kurikulum.create');
    Route::post('/kurikulum/store', [AdminKurikulumController::class, 'store'])->name('kurikulum.store');
    Route::get('/kurikulum/edit/{id}', [AdminKurikulumController::class, 'edit'])->name('kurikulum.edit');
    Route::put('/kurikulum/update/{id}', [AdminKurikulumController::class, 'update'])->name('kurikulum.update');
    Route::delete('/kurikulum/delete/{id}', [AdminKurikulumController::class, 'destroy'])->name('kurikulum.delete');

    // Beasiswa
    Route::get('/beasiswa', [AdminBeasiswaController::class, 'index'])->name('beasiswa.index');
    Route::get('/beasiswa/create', [AdminBeasiswaController::class, 'create'])->name('beasiswa.create');
    Route::post('/beasiswa/store', [AdminBeasiswaController::class, 'store'])->name('beasiswa.store');
    Route::get('/beasiswa/edit/{id}', [AdminBeasiswaController::class, 'edit'])->name('beasiswa.edit');
    Route::put('/beasiswa/update/{id}', [AdminBeasiswaController::class, 'update'])->name('beasiswa.update');
    Route::delete('/beasiswa/delete/{id}', [AdminBeasiswaController::class, 'destroy'])->name('beasiswa.delete');

    // Prestasi Mahasiswa
    Route::get('/prestasi-mahasiswa', [AdminPrestasiMahasiswaController::class, 'index'])->name('prestasi-mahasiswa.index');
    Route::get('/prestasi-mahasiswa/create', [AdminPrestasiMahasiswaController::class, 'create'])->name('prestasi-mahasiswa.create');
    Route::post('/prestasi-mahasiswa/store', [AdminPrestasiMahasiswaController::class, 'store'])->name('prestasi-mahasiswa.store');
    Route::get('/prestasi-mahasiswa/edit/{id}', [AdminPrestasiMahasiswaController::class, 'edit'])->name('prestasi-mahasiswa.edit');
    Route::put('/prestasi-mahasiswa/update/{id}', [AdminPrestasiMahasiswaController::class, 'update'])->name('prestasi-mahasiswa.update');
    Route::delete('/prestasi-mahasiswa/delete/{id}', [AdminPrestasiMahasiswaController::class, 'destroy'])->name('prestasi-mahasiswa.destroy');

    // Tujuan & Sasaran Strategi Prodi
    Route::get('/tujuan-prodi', [AdminTujuanProdiController::class, 'index'])->name('tujuan-prodi.index');
    Route::post('/tujuan-prodi/tujuan', [AdminTujuanProdiController::class, 'storeTujuan'])->name('tujuan-prodi.tujuan.store');
    Route::put('/tujuan-prodi/tujuan/{tujuan}', [AdminTujuanProdiController::class, 'updateTujuan'])->name('tujuan-prodi.tujuan.update');
    Route::delete('/tujuan-prodi/tujuan/{tujuan}', [AdminTujuanProdiController::class, 'destroyTujuan'])->name('tujuan-prodi.tujuan.destroy');
    Route::post('/tujuan-prodi/sasaran-strategi', [AdminTujuanProdiController::class, 'storeSasaranStrategi'])->name('tujuan-prodi.sasaran-strategi.store');
    Route::put('/tujuan-prodi/sasaran-strategi/{sasaranStrategi}', [AdminTujuanProdiController::class, 'updateSasaranStrategi'])->name('tujuan-prodi.sasaran-strategi.update');
    Route::delete('/tujuan-prodi/sasaran-strategi/{sasaranStrategi}', [AdminTujuanProdiController::class, 'destroySasaranStrategi'])->name('tujuan-prodi.sasaran-strategi.destroy');

    // Akun
    Route::get('/akun', [AdminAkunController::class, 'index'])->name('akun.index');
    Route::put('/akun', [AdminAkunController::class, 'update'])->name('akun.update');
});