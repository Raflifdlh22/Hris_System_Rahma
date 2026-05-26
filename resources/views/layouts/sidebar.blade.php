<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">



    <!-- BRAND -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">

        <div class="sidebar-brand-text mx-3">

            1988 Pocha

        </div>

    </a>



    <hr class="sidebar-divider">





    <!-- ================================================= -->
    <!-- ADMIN -->
    <!-- ================================================= -->
    @role('admin')

    <div class="sidebar-heading">

        ADMIN

    </div>



    <!-- DASHBOARD -->
    <li class="nav-item">

        <a class="nav-link"
           href="{{ route('admin.dashboard') }}">

            <i class="fas fa-fw fa-tachometer-alt"></i>

            <span>Dashboard</span>

        </a>

    </li>



    <hr class="sidebar-divider">



    <!-- USER -->
    <li class="nav-item">

        <a class="nav-link"
           href="{{ route('admin.user.index') }}">

            <i class="fas fa-users"></i>

            <span>Manajemen User</span>

        </a>

    </li>



    <!-- KARYAWAN -->
    <li class="nav-item">

        <a class="nav-link"
           href="/admin/karyawan">

            <i class="fas fa-user-tie"></i>

            <span>Karyawan</span>

        </a>

    </li>



    <!-- ABSENSI -->
    <li class="nav-item">

        <a class="nav-link"
           href="{{ route('admin.absensi.harian') }}">

            <i class="fas fa-clock"></i>

            <span>Monitoring Absensi</span>

        </a>

    </li>



    <!-- CUTI -->
    <li class="nav-item">

        <a class="nav-link"
           href="{{ route('admin.cuti.index') }}">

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

        MANAGER

    </div>



    <!-- DASHBOARD -->
    <li class="nav-item">

        <a class="nav-link"
           href="{{ route('manager.dashboard') }}">

            <i class="fas fa-fw fa-tachometer-alt"></i>

            <span>Dashboard</span>

        </a>

    </li>



    <hr class="sidebar-divider">



    <!-- CUTI -->
    <li class="nav-item">

        <a class="nav-link"
           href="{{ route('manager.cuti.index') }}">

            <i class="fas fa-check-circle"></i>

            <span>Approval Cuti</span>

        </a>

    </li>



    <!-- ABSENSI -->
    <li class="nav-item">

        <a class="nav-link"
           href="{{ route('absensi.harian') }}">

            <i class="fas fa-clock"></i>

            <span>Monitoring Absensi</span>

        </a>

    </li>

    @endrole







    <!-- ================================================= -->
    <!-- PEGAWAI -->
    <!-- ================================================= -->
    @role('pegawai')

    <div class="sidebar-heading">

        PEGAWAI

    </div>



    <!-- DASHBOARD -->
    <li class="nav-item">

        <a class="nav-link"
           href="{{ route('pegawai.dashboard') }}">

            <i class="fas fa-fw fa-tachometer-alt"></i>

            <span>Dashboard</span>

        </a>

    </li>



    <hr class="sidebar-divider">



    <!-- AJUKAN CUTI -->
    <li class="nav-item">

        <a class="nav-link"
           href="{{ route('pegawai.cuti.create') }}">

            <i class="fas fa-calendar-plus"></i>

            <span>Ajukan Cuti</span>

        </a>

    </li>



    <!-- STATUS CUTI -->
    <li class="nav-item">

        <a class="nav-link"
           href="{{ route('pegawai.cuti.index') }}">

            <i class="fas fa-calendar-check"></i>

            <span>Status Cuti</span>

        </a>

    </li>



    <!-- PRESENSI -->
    <li class="nav-item">

        <a class="nav-link"
           href="{{ route('pegawai.absensi.create') }}">

            <i class="fas fa-clock"></i>

            <span>Presensi</span>

        </a>

    </li>

    @endrole

</ul>