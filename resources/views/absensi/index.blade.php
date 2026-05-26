@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <!-- ===================================================== -->
    <!-- HEADER -->
    <!-- ===================================================== -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">

        <!-- TITLE -->
        <div>

            <h1 class="h3 mb-1 text-gray-800 font-weight-bold">

                Data Absensi Pegawai

            </h1>

            <p class="text-muted mb-0">

                Monitoring kehadiran pegawai berdasarkan tanggal dan bulan

            </p>

        </div>





        <!-- ===================================================== -->
        <!-- BUTTON EXPORT -->
        <!-- ===================================================== -->
        <div class="d-flex flex-wrap gap-2">

            {{-- ADMIN --}}
            @if(auth()->user()->hasRole('admin'))

                <!-- EXPORT EXCEL -->
                <a href="{{ route('admin.absensi.excel') }}"
                   class="btn btn-success shadow-sm rounded-pill px-4 py-2"
                   style="transition:.2s;">

                    <i class="fas fa-file-excel mr-1"></i>

                    Export Excel

                </a>





                <!-- EXPORT PDF -->
                <a href="{{ route('admin.absensi.pdf') }}"
                   class="btn btn-danger shadow-sm rounded-pill px-4 py-2"
                   style="transition:.2s;">

                    <i class="fas fa-file-pdf mr-1"></i>

                    Export PDF

                </a>





            {{-- MANAGER --}}
            @elseif(auth()->user()->hasRole('manager'))

                <!-- EXPORT EXCEL -->
                <a href="{{ route('manager.absensi.excel') }}"
                   class="btn btn-success shadow-sm rounded-pill px-4 py-2"
                   style="transition:.2s;">

                    <i class="fas fa-file-excel mr-1"></i>

                    Export Excel

                </a>





                <!-- EXPORT PDF -->
                <a href="{{ route('manager.absensi.pdf') }}"
                   class="btn btn-danger shadow-sm rounded-pill px-4 py-2"
                   style="transition:.2s;">

                    <i class="fas fa-file-pdf mr-1"></i>

                    Export PDF

                </a>

            @endif

        </div>

    </div>






    <!-- ===================================================== -->
    <!-- ALERT SUCCESS -->
    <!-- ===================================================== -->
    @if(session('success'))

        <div class="alert alert-success shadow-sm border-0">

            <i class="fas fa-check-circle"></i>

            {{ session('success') }}

        </div>

    @endif






    <!-- ===================================================== -->
    <!-- ALERT ERROR -->
    <!-- ===================================================== -->
    @if(session('error'))

        <div class="alert alert-danger shadow-sm border-0">

            <i class="fas fa-times-circle"></i>

            {{ session('error') }}

        </div>

    @endif






    <!-- ===================================================== -->
    <!-- FILTER CARD -->
    <!-- ===================================================== -->
    <div class="card shadow border-0 mb-4">

        <div class="card-header bg-primary text-white">

            <h6 class="m-0 font-weight-bold">

                <i class="fas fa-filter"></i>

                Filter Absensi

            </h6>

        </div>





        <div class="card-body">

            <form method="GET"
                  class="row align-items-end">




                <!-- FILTER TANGGAL -->
                <div class="col-md-4 mb-3">

                    <label class="font-weight-bold">

                        Filter Tanggal

                    </label>

                    <input type="date"
                           name="tanggal"
                           class="form-control shadow-sm"
                           value="{{ request('tanggal') }}">

                </div>






                <!-- FILTER BULAN -->
                <div class="col-md-4 mb-3">

                    <label class="font-weight-bold">

                        Filter Bulan

                    </label>

                    @php
                        $bulan = [
                            1 => 'Januari',
                            2 => 'Februari',
                            3 => 'Maret',
                            4 => 'April',
                            5 => 'Mei',
                            6 => 'Juni',
                            7 => 'Juli',
                            8 => 'Agustus',
                            9 => 'September',
                            10 => 'Oktober',
                            11 => 'November',
                            12 => 'Desember'
                        ];
                    @endphp

                    <select name="bulan"
                            class="form-control shadow-sm">

                        <option value="">
                            -- Semua Bulan --
                        </option>

                        @foreach($bulan as $key => $nama)

                            <option value="{{ $key }}"
                                {{ request('bulan') == $key ? 'selected' : '' }}>

                                {{ $nama }}

                            </option>

                        @endforeach

                    </select>

                </div>






                <!-- BUTTON -->
                <div class="col-md-4 mb-3">

                    <button class="btn btn-primary shadow-sm">

                        <i class="fas fa-search"></i>

                        Filter Data

                    </button>





                    <a href=""
                       class="btn btn-secondary shadow-sm">

                        <i class="fas fa-sync"></i>

                        Reset

                    </a>

                </div>

            </form>

        </div>

    </div>






    <!-- ===================================================== -->
    <!-- TABLE CARD -->
    <!-- ===================================================== -->
    <div class="card shadow border-0">

        <div class="card-header bg-white py-3">

            <h6 class="m-0 font-weight-bold text-primary">

                <i class="fas fa-table"></i>

                Riwayat Absensi Pegawai

            </h6>

        </div>





        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover table-bordered align-middle">

                    <thead class="bg-primary text-white">

                        <tr>

                            <th width="5%">
                                No
                            </th>

                            <th>
                                Nama Pegawai
                            </th>

                            <th>
                                Tanggal
                            </th>

                            <th>
                                Jam Masuk
                            </th>

                            <th>
                                Status Kehadiran
                            </th>

                        </tr>

                    </thead>






                    <tbody>

                        @forelse($absensis as $a)

                        <tr>

                            <!-- NO -->
                            <td class="text-center">

                                {{ $loop->iteration }}

                            </td>






                            <!-- NAMA -->
                            <td>

                                <div class="font-weight-bold text-dark">

                                    {{ $a->user->name ?? '-' }}

                                </div>

                            </td>






                            <!-- TANGGAL -->
                            <td>

                                <i class="fas fa-calendar-alt text-primary"></i>

                                {{ \Carbon\Carbon::parse($a->tanggal)->format('d M Y') }}

                            </td>

                            <!-- JAM -->
                            <td>

                                <i class="fas fa-clock text-success"></i>

                                {{ $a->jam_masuk }}

                            </td>






                            <!-- STATUS -->
                            <td class="text-center">

                                @if($a->status == 'hadir')

                                    <span class="badge bg-success text-white px-3 py-2 shadow-sm">

                                        <i class="fas fa-check-circle"></i>

                                        Hadir

                                    </span>

                                @elseif($a->status == 'terlambat')

                                    <span class="badge bg-danger text-white px-3 py-2 shadow-sm">

                                        <i class="fas fa-exclamation-circle"></i>

                                        Terlambat

                                    </span>

                                @else

                                    <span class="badge bg-secondary text-white px-3 py-2 shadow-sm">

                                        {{ ucfirst($a->status) }}

                                    </span>

                                @endif

                            </td>

                        </tr>






                        @empty

                        <tr>

                            <td colspan="5"
                                class="text-center py-5">

                                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486740.png"
                                     width="80"
                                     class="mb-3">

                                <h5 class="text-muted">

                                    Data absensi belum tersedia

                                </h5>

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection