<a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none fw-bold fs-5 mb-3 mb-lg-4 d-block">PsyCare <span style="color:#ff8cc8">Admin</span></a>
<div class="small text-white-50 mb-2">Menu</div>
<ul class="nav nav-pills flex-column gap-1 mb-auto">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2 me-2"></i><span>Dashboard</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.srq-pertanyaan.*') ? 'active' : '' }}" href="{{ route('admin.srq-pertanyaan.index') }}">
            <i class="bi bi-list-check me-2"></i><span>Data Pertanyaan SRQ-20</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.coping-strategies.*') ? 'active' : '' }}" href="{{ route('admin.coping-strategies.index') }}">
            <i class="bi bi-heart-pulse me-2"></i><span>Edukasi Coping</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.skoring-psikometrik.*') ? 'active' : '' }}" href="{{ route('admin.skoring-psikometrik.index') }}">
            <i class="bi bi-calculator me-2"></i><span>Skoring Psikometrik</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.hasil-skrining.*') ? 'active' : '' }}" href="{{ route('admin.hasil-skrining.index') }}">
            <i class="bi bi-clipboard-data me-2"></i><span>Hasil Skrining</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}" href="{{ route('admin.laporan.index') }}">
            <i class="bi bi-file-earmark-bar-graph me-2"></i><span>Laporan</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.pengaturan.*') ? 'active' : '' }}" href="{{ route('admin.pengaturan.edit') }}">
            <i class="bi bi-gear me-2"></i><span>Pengaturan</span>
        </a>
    </li>
</ul>
<form method="post" action="{{ route('admin.logout') }}" class="mt-3 mt-lg-4">
    @csrf
    <button type="submit" class="btn btn-outline-light w-100 btn-sm">
        <i class="bi bi-box-arrow-right me-1"></i> Logout
    </button>
</form>
