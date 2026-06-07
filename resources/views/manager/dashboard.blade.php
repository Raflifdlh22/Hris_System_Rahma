@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">

        <div>

            <h1 class="h3 mb-0 text-gray-800 fw-bold">

                Dashboard Manager

            </h1>

            <p class="text-muted">

                Monitoring aktivitas dan performa karyawan

            </p>

        </div>

        <div>

            <span class="badge bg-primary p-2 shadow-sm text-white">

                {{ now()->format('d M Y') }}

            </span>

        </div>

    </div>



    <!-- WELCOME -->
    <div class="card border-0 shadow-lg mb-4"
         style="border-radius:20px;
                background: linear-gradient(135deg,#1cc88a,#13855c);">

        <div class="card-body text-white p-5">

            <div class="row align-items-center">

                <div class="col-md-8">

                    <h2 class="fw-bold">

                        Selamat Datang Manager 👋

                    </h2>

                    <p class="mb-0">

                        Kelola approval cuti dan monitoring absensi
                        seluruh pegawai secara realtime.

                    </p>

                </div>

                <div class="col-md-4 text-end">

                    <i class="fas fa-user-tie fa-5x opacity-50"></i>

                </div>

            </div>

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



        <!-- HADIR HARI INI -->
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



        <!-- PENDING CUTI -->
        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-left-warning shadow h-100 py-2"
                 style="border-radius:18px;">

                <div class="card-body">

                    <div class="row no-gutters align-items-center">

                        <div class="col mr-2">

                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">

                                Pending Approval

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



        <!-- TOTAL ABSENSI -->
        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-left-danger shadow h-100 py-2"
                 style="border-radius:18px;">

                <div class="card-body">

                    <div class="row no-gutters align-items-center">

                        <div class="col mr-2">

                            <div class="text-xs fw-bold text-danger text-uppercase mb-1">

                                Total Absensi

                            </div>

                            <div class="h4 mb-0 fw-bold text-gray-800">

                                {{ $totalAbsensi ?? 0 }}

                            </div>

                        </div>

                        <div class="col-auto">

                            <i class="fas fa-clock fa-2x text-gray-300"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>



    <!-- CONTENT -->
    <div class="row">

        <!-- QUICK MENU -->
        <div class="col-lg-6 mb-4">

            <div class="card shadow border-0"
                 style="border-radius:20px;">

                <div class="card-header bg-white">

                    <h6 class="m-0 fw-bold text-success">

                        Quick Menu Manager

                    </h6>

                </div>

                <div class="card-body">

                    <a href="{{ route('manager.cuti.index') }}"
                       class="btn btn-success mb-3 w-100 p-3">

                        <i class="fas fa-check-circle"></i>

                        Approval Cuti

                    </a>



                    <a href="{{ route('absensi.harian') }}"
                       class="btn btn-primary mb-3 w-100 p-3">

                        <i class="fas fa-clock"></i>

                        Monitoring Absensi

                    </a>

                </div>

            </div>

        </div>



        <!-- AKTIVITAS -->
        <div class="col-lg-6 mb-4">

            <div class="card shadow border-0"
                 style="border-radius:20px;">

                <div class="card-header bg-white">

                    <h6 class="m-0 fw-bold text-success">

                        Aktivitas Manager

                    </h6>

                </div>

                <div class="card-body">

                    <p>

                        ✅ Monitoring pegawai aktif

                    </p>

                    <p>

                        📍 Tracking absensi realtime

                    </p>

                    <p>

                        📸 Validasi selfie absensi

                    </p>

                    <p>

                        📝 Approval cuti berjalan

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection