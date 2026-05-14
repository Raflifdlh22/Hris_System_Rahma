<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

<a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
    <div class="sidebar-brand-text mx-3">1988 Pocha</div>
</a>

<hr class="sidebar-divider">

<!-- ================================================= -->
<!-- ADMIN -->
<!-- ================================================= -->

@role('admin')

<div class="sidebar-heading">ADMIN</div>

<li class="nav-item">
    <a class="nav-link" href="/dashboard">
        <i class="fas fa-fw fa-tachometer-alt"></i>
        <span>Dashboard</span>
    </a>
</li>

<hr class="sidebar-divider">

<li class="nav-item">
    <a class="nav-link" href="/admin/karyawan">
        <i class="fas fa-users"></i>
        <span>Karyawan</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="/absensi">
        <i class="fas fa-clock"></i>
        <span>Absensi</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="{{ route('admin.cuti.index') }}">
        <i class="fas fa-calendar"></i>
        <span>Semua Data Cuti</span>
    </a>
</li>

@endrole

<!-- ================================================= -->
<!-- MANAGER -->
<!-- ================================================= -->
@role('manager')

<div class="sidebar-heading">
    Manager
</div>

<!-- Approval -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('manager.cuti.index') }}">
        <i class="fas fa-check-circle"></i>
        <span>Approval Cuti</span>
    </a>
</li>

@endrole

<!-- ================================================= -->
<!-- PEGAWAI -->
<!-- ================================================= -->
@role('pegawai')
<div class="sidebar-heading">
    Pegawai
</div>

<!-- Ajukan Cuti -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('pegawai.cuti.create') }}">
        <i class="fas fa-calendar-plus"></i>
        <span>Ajukan Cuti</span>
    </a>
</li>

<!-- Status Cuti -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('pegawai.cuti.index') }}">
        <i class="fas fa-calendar-check"></i>
        <span>Status Cuti</span>
    </a>
</li>

<!-- Absensi -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('pegawai.absensi.index') }}">
        <i class="fas fa-clock"></i>
        <span>Absensi</span>
    </a>
</li>


@endrole


</ul>