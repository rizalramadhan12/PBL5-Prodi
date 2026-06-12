<li class="sidebar-header">
    Menu Utama
</li>

<li class="sidebar-item {{ request()->routeIs('admin.index') ? 'active' : '' }}">
    <a class="sidebar-link" href="{{ route('admin.index') }}">
        <i class="align-middle" data-feather="grid"></i>
        <span class="align-middle">Dashboard</span>
    </a>
</li>

<li class="sidebar-header">
    Konten Dinamis
</li>

<li class="sidebar-item {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
    <a class="sidebar-link" href="{{ route('admin.berita.index') }}">
        <i class="align-middle" data-feather="file-text"></i>
        <span class="align-middle">Berita</span>
    </a>
</li>

<li class="sidebar-item {{ request()->routeIs('admin.tujuan-prodi.*') ? 'active' : '' }}">
    <a class="sidebar-link" href="{{ route('admin.tujuan-prodi.index') }}">
        <i class="align-middle" data-feather="target"></i>
        <span class="align-middle">Tujuan & Sasaran Prodi</span>
    </a>
</li>

<li class="sidebar-header">
    Data SDM
</li>

<li class="sidebar-item {{ request()->routeIs('admin.dosen.*') ? 'active' : '' }}">
    <a class="sidebar-link" href="{{ route('admin.dosen.index') }}">
        <i class="align-middle" data-feather="users"></i>
        <span class="align-middle">Dosen</span>
    </a>
</li>

<li class="sidebar-item {{ request()->routeIs('admin.plp-admin.*') ? 'active' : '' }}">
    <a class="sidebar-link" href="{{ route('admin.plp-admin.index') }}">
        <i class="align-middle" data-feather="user-check"></i>
        <span class="align-middle">PLP &amp; Admin</span>
    </a>
</li>

<li class="sidebar-header">
    Profil Prodi
</li>

<li class="sidebar-item {{ request()->routeIs('admin.struktur-organisasi.*') ? 'active' : '' }}">
    <a class="sidebar-link" href="{{ route('admin.struktur-organisasi.index') }}">
        <i class="align-middle" data-feather="git-branch"></i>
        <span class="align-middle">Struktur Organisasi</span>
    </a>
</li>

<li class="sidebar-item {{ request()->routeIs('admin.akreditasi.*') ? 'active' : '' }}">
    <a class="sidebar-link" href="{{ route('admin.akreditasi.index') }}">
        <i class="align-middle" data-feather="shield"></i>
        <span class="align-middle">Akreditasi</span>
    </a>
</li>

<li class="sidebar-item {{ request()->routeIs('admin.fasilitas.*') ? 'active' : '' }}">
    <a class="sidebar-link" href="{{ route('admin.fasilitas.index') }}">
        <i class="align-middle" data-feather="home"></i>
        <span class="align-middle">Fasilitas</span>
    </a>
</li>

<li class="sidebar-header">
    Akademik
</li>


<li class="sidebar-item {{ request()->routeIs('admin.kalender-akademik.*') ? 'active' : '' }}">
    <a class="sidebar-link" href="{{ route('admin.kalender-akademik.index') }}">
        <i class="align-middle" data-feather="calendar"></i>
        <span class="align-middle">Kalender Akademik</span>
    </a>
</li>

<li class="sidebar-item {{ request()->routeIs('admin.kurikulum.*') ? 'active' : '' }}">
    <a class="sidebar-link" href="{{ route('admin.kurikulum.index') }}">
        <i class="align-middle" data-feather="book-open"></i>
        <span class="align-middle">Kurikulum</span>
    </a>
</li>

<li class="sidebar-item {{ request()->routeIs('admin.beasiswa.*') ? 'active' : '' }}">
    <a class="sidebar-link" href="{{ route('admin.beasiswa.index') }}">
        <i class="align-middle" data-feather="dollar-sign"></i>
        <span class="align-middle">Informasi Beasiswa</span>
    </a>
</li>

<li class="sidebar-header">
    Prestasi
</li>

<li class="sidebar-item {{ request()->routeIs('admin.prestasi-mahasiswa.*') ? 'active' : '' }}">
    <a class="sidebar-link" href="{{ route('admin.prestasi-mahasiswa.index') }}">
        <i class="align-middle" data-feather="award"></i>
        <span class="align-middle">Prestasi Mahasiswa</span>
    </a>
</li>

<li class="sidebar-header">
    Konten Statis
</li>

<li class="sidebar-item {{ request()->routeIs('admin.konten.visi-misi') ? 'active' : '' }}">
    <a class="sidebar-link" href="{{ route('admin.konten.visi-misi') }}">
        <i class="align-middle" data-feather="eye"></i>
        <span class="align-middle">Visi &amp; Misi</span>
    </a>
</li>

<li class="sidebar-item {{ request()->routeIs('admin.konten.kontak') ? 'active' : '' }}">
    <a class="sidebar-link" href="{{ route('admin.konten.kontak') }}">
        <i class="align-middle" data-feather="map-pin"></i>
        <span class="align-middle">Info Kontak</span>
    </a>
</li>

<li class="sidebar-header">
    Akun
</li>

<li class="sidebar-item {{ request()->routeIs('admin.akun.*') ? 'active' : '' }}">
    <a class="sidebar-link" href="{{ route('admin.akun.index') }}">
        <i class="align-middle" data-feather="settings"></i>
        <span class="align-middle">Pengaturan Akun</span>
    </a>
</li>

<li class="sidebar-item">
    <a class="sidebar-link" href="{{ url('/') }}" target="_blank">
        <i class="align-middle" data-feather="external-link"></i>
        <span class="align-middle">Lihat Website</span>
    </a>
</li>

<li class="sidebar-item">
    <a class="sidebar-link text-danger" href="#"
        onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();">
        <i class="align-middle" data-feather="log-out"></i>
        <span class="align-middle">Logout</span>
    </a>
</li>

<form id="sidebar-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
</form>