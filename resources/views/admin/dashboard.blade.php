@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">

        <div>
            <h1 class="h3 mb-0 text-gray-800 fw-bold">
                Dashboard Admin
            </h1>

            <p class="text-muted">
                Selamat datang kembali,
                {{ auth()->user()->name }}
            </p>
        </div>

        <div>
            <span class="badge bg-primary p-2 shadow-sm text-white">
                {{ now()->format('d M Y') }}
            </span>
        </div>

    </div>



    <!-- WELCOME BANNER -->
    <div class="card border-0 shadow-lg mb-4"
         style="border-radius:20px;
                background: linear-gradient(135deg,#4e73df,#224abe);">

        <div class="card-body text-white p-5">

            <h2 class="fw-bold">
                Welcome to 1988 Pocha HRIS
            </h2>

            <p class="mb-0">
                Sistem manajemen HR modern untuk absensi,
                cuti, dan monitoring karyawan.
            </p>

        </div>

    </div>



    <!-- STATISTIK -->
    <div class="row">

        <!-- TOTAL PEGAWAI -->
        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-left-primary shadow h-100 py-2"
                 style="border-radius:18px;">

                <div class="card-body">

                    <div class="row no-gutters align-items-center">

                        <div class="col mr-2">

                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                                Total Pegawai
                            </div>

                            <div class="h4 mb-0 fw-bold text-gray-800">
                                {{ $totalPegawai ?? 0 }}
                            </div>

                        </div>

                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>

                    </div>

                </div>

            </div>

        </div>



        <!-- ABSENSI HARI INI -->
        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-left-success shadow h-100 py-2"
                 style="border-radius:18px;">

                <div class="card-body">

                    <div class="row no-gutters align-items-center">

                        <div class="col mr-2">

                            <div class="text-xs fw-bold text-success text-uppercase mb-1">
                                Hadir Hari Ini
                            </div>

                            <div class="h4 mb-0 fw-bold text-gray-800">
                                {{ $hadirHariIni ?? 0 }}
                            </div>

                        </div>

                        <div class="col-auto">
                            <i class="fas fa-user-check fa-2x text-gray-300"></i>
                        </div>

                    </div>

                </div>

            </div>

        </div>



        <!-- CUTI -->
        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-left-warning shadow h-100 py-2"
                 style="border-radius:18px;">

                <div class="card-body">

                    <div class="row no-gutters align-items-center">

                        <div class="col mr-2">

                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">
                                Pending Cuti
                            </div>

                            <div class="h4 mb-0 fw-bold text-gray-800">
                                {{ $pendingCuti ?? 0 }}
                            </div>

                        </div>

                        <div class="col-auto">
                            <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                        </div>

                    </div>

                </div>

            </div>

        </div>



        <!-- MANAGER -->
        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-left-danger shadow h-100 py-2"
                 style="border-radius:18px;">

                <div class="card-body">

                    <div class="row no-gutters align-items-center">

                        <div class="col mr-2">

                            <div class="text-xs fw-bold text-danger text-uppercase mb-1">
                                Total Manager
                            </div>

                            <div class="h4 mb-0 fw-bold text-gray-800">
                                {{ $totalManager ?? 0 }}
                            </div>

                        </div>

                        <div class="col-auto">
                            <i class="fas fa-user-tie fa-2x text-gray-300"></i>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>



    <!-- QUICK MENU -->
    <div class="row">

        <div class="col-lg-6 mb-4">

            <div class="card shadow border-0"
                 style="border-radius:20px;">

                <div class="card-header bg-white">

                    <h6 class="m-0 fw-bold text-primary">
                        Quick Menu
                    </h6>

                </div>

                <div class="card-body">

                    <a href="{{ route('admin.user.index') }}"
                       class="btn btn-primary mb-2 w-100">

                        <i class="fas fa-users"></i>
                        Manajemen User

                    </a>

                    <a href="/admin/karyawan"
                       class="btn btn-success mb-2 w-100">

                        <i class="fas fa-user-tie"></i>
                        Data Karyawan

                    </a>

                    <a href="{{ route('admin.cuti.index') }}"
                       class="btn btn-warning mb-2 w-100 text-white">

                        <i class="fas fa-calendar"></i>
                        Data Cuti

                    </a>

                </div>

            </div>

        </div>



        <!-- AKTIVITAS -->
        <div class="col-lg-6 mb-4">

            <div class="card shadow border-0"
                 style="border-radius:20px;">

                <div class="card-header bg-white">

                    <h6 class="m-0 fw-bold text-primary">
                        Aktivitas Hari Ini
                    </h6>

                </div>

                <div class="card-body">

                    <p>
                        ✅ Sistem HRIS aktif
                    </p>

                    <p>
                        👨‍💼 Monitoring pegawai realtime
                    </p>

                    <p>
                        📍 GPS Absensi aktif
                    </p>

                    <p>
                        📸 Kamera selfie aktif
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection