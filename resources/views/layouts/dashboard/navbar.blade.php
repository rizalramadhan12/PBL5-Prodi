<a class="sidebar-toggle js-sidebar-toggle">
    <i class="hamburger align-self-center"></i>
</a>

<div class="navbar-collapse collapse">
    <ul class="navbar-nav navbar-align">
        <li class="nav-item dropdown">
            <a class="nav-icon dropdown-toggle d-inline-block d-sm-none" href="#" data-bs-toggle="dropdown">
                <i class="align-middle" data-feather="settings"></i>
            </a>

            <a class="nav-link dropdown-toggle d-none d-sm-inline-block" href="#" data-bs-toggle="dropdown">
                <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center me-1"
                    style="width:32px;height:32px;font-size:0.85rem;font-weight:700;">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </span>
                <span class="text-dark">{{ Auth::user()->name }}</span>
            </a>

            <div class="dropdown-menu dropdown-menu-end">
                <div class="dropdown-header text-muted small px-3 py-2">
                    {{ Auth::user()->email }}
                </div>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="{{ url('/') }}" target="_blank">
                    <i class="align-middle me-1" data-feather="home"></i> Lihat Website
                </a>
                <div class="dropdown-divider"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="align-middle me-1" data-feather="log-out"></i> Logout
                    </button>
                </form>
            </div>
        </li>
    </ul>
</div>
