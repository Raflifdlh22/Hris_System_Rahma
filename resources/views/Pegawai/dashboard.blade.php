@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">

        <div>

            <h1 class="h3 mb-0 text-gray-800 fw-bold">

                Dashboard Pegawai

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



    <!-- WELCOME -->
    <div class="card border-0 shadow-lg mb-4"
         style="border-radius:20px;
                background: linear-gradient(135deg,#4e73df,#224abe);">

        <div class="card-body text-white p-5">

            <div class="row align-items-center">

                <div class="col-md-8">

                    <h2 class="fw-bold">

                        Halo {{ auth()->user()->name }} 👋

                    </h2>

                    <p class="mb-0">

                        Selamat bekerja dan semoga harimu menyenangkan.

                    </p>

                </div>

                <div class="col-md-4 text-end">

                    <i class="fas fa-user-circle fa-5x opacity-50"></i>

                </div>

            </div>

        </div>

    </div>



    <!-- STATISTIK -->
    <div class="row">

        <!-- ABSENSI -->
        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-left-success shadow h-100 py-2"
                 style="border-radius:18px;">

                <div class="card-body">

                    <div class="row no-gutters align-items-center">

                        <div class="col mr-2">

                            <div class="text-xs fw-bold text-success text-uppercase mb-1">

                                Status Kehadiran

                            </div>

                            <div class="h5 mb-0 fw-bold text-gray-800">

                                Hadir

                            </div>

                        </div>

                        <div class="col-auto">

                            <i class="fas fa-user-check fa-2x text-gray-300"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        <!-- TOTAL CUTI -->
        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-left-warning shadow h-100 py-2"
                 style="border-radius:18px;">

                <div class="card-body">

                    <div class="row no-gutters align-items-center">

                        <div class="col mr-2">

                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">

                                Total Pengajuan

                            </div>

                            <div class="h5 mb-0 fw-bold text-gray-800">

                                {{ $totalCuti ?? 0 }}

                            </div>

                        </div>

                        <div class="col-auto">

                            <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        <!-- SISA CUTI -->
        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-left-primary shadow h-100 py-2"
                 style="border-radius:18px;">

                <div class="card-body">

                    <div class="row no-gutters align-items-center">

                        <div class="col mr-2">

                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">

                                Sisa Cuti

                            </div>

                            <div class="h5 mb-0 fw-bold text-gray-800">

                                12 Hari

                            </div>

                        </div>

                        <div class="col-auto">

                            <i class="fas fa-plane fa-2x text-gray-300"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        <!-- JAM -->
        <div class="col-xl-3 col-md-6 mb-4">

            <div class="card border-left-danger shadow h-100 py-2"
                 style="border-radius:18px;">

                <div class="card-body">

                    <div class="row no-gutters align-items-center">

                        <div class="col mr-2">

                            <div class="text-xs fw-bold text-danger text-uppercase mb-1">

                                Jam Sekarang

                            </div>

                            <div class="h5 mb-0 fw-bold text-gray-800"
                                id="clock">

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

        <!-- PROFILE -->
        <div class="col-lg-5 mb-4">

            <div class="card shadow border-0"
                 style="border-radius:20px;">

                <div class="card-header bg-white">

                    <h6 class="m-0 fw-bold text-primary">

                        Informasi Pegawai

                    </h6>

                </div>

                <div class="card-body text-center">

                    <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}"
                         class="rounded-circle mb-3 shadow"
                         width="100">

                    <h5 class="fw-bold">

                        {{ auth()->user()->name }}

                    </h5>

                    <p class="text-muted">

                        {{ auth()->user()->email }}

                    </p>

                    <hr>

                    <p>

                        <strong>Role :</strong>
                        Pegawai

                    </p>

                    <p>

                        <strong>Status :</strong>

                        <span class="badge bg-success">

                            Aktif

                        </span>

                    </p>

                </div>

            </div>

        </div>



        <!-- QUICK MENU -->
        <div class="col-lg-7 mb-4">

            <div class="card shadow border-0"
                 style="border-radius:20px;">

                <div class="card-header bg-white">

                    <h6 class="m-0 fw-bold text-primary">

                        Quick Menu

                    </h6>

                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <a href="{{ route('pegawai.absensi.index') }}"
                               class="btn btn-primary w-100 p-3">

                                <i class="fas fa-clock fa-2x mb-2"></i>
                                <br>

                                Presensi

                            </a>

                        </div>

                        <div class="col-md-6 mb-3">

                            <a href="{{ route('pegawai.cuti.create') }}"
                               class="btn btn-success w-100 p-3">

                                <i class="fas fa-calendar-plus fa-2x mb-2"></i>
                                <br>

                                Ajukan Cuti

                            </a>

                        </div>

                        <div class="col-md-6 mb-3">

                            <a href="{{ route('pegawai.cuti.index') }}"
                               class="btn btn-warning w-100 p-3 text-white">

                                <i class="fas fa-calendar-check fa-2x mb-2"></i>
                                <br>

                                Status Cuti

                            </a>

                        </div>

                        <div class="col-md-6 mb-3">

                            <a href="/profile"
                               class="btn btn-info w-100 p-3 text-white">

                                <i class="fas fa-user fa-2x mb-2"></i>
                                <br>

                                Profile

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>



<!-- CLOCK -->
<script>

function updateClock()
{
    const now = new Date();

    const time = now.toLocaleTimeString();

    document.getElementById('clock').innerHTML = time;
}

setInterval(updateClock, 1000);

updateClock();

</script>

@endsection