@extends('layouts.app')

@section('content')

<div class="container-fluid">

<h3 class="mb-4">
    Data Absensi
</h3>



<!-- SUCCESS -->
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif



<!-- ERROR -->
@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<!-- FILTER -->
<form method="GET" class="row mb-3">
    <!-- FILTER TANGGAL -->
    <div class="col-md-3">
        <input type="date"
            name="tanggal"
            class="form-control"
            value="{{ request('tanggal') }}">
    </div>

<!-- FILTER BULAN -->
<div class="col-md-3">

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
            class="form-control">

        <option value="">
            -- Filter Bulan --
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
    <div class="col-md-2">
        <button class="btn btn-primary">Filter</button>
    </div>
</form>

<!-- TABLE -->
<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($absensis as $a)
                    <tr>
                        <!-- NO -->
                        <td>{{ $loop->iteration }}</td>
                        <!-- NAMA -->
                        <td>{{ $a->user->name ?? '-' }}</td>
                        <!-- TANGGAL -->
                        <td>{{ \Carbon\Carbon::parse($a->tanggal)->format('d M Y') }}</td>
                        <!-- JAM MASUK -->
                        <td>{{ $a->jam_masuk }}</td>
                        <!-- STATUS -->
                        <td>
                            @if($a->status == 'hadir')
                                <span class="badge bg-success">Hadir</span>
                            @elseif($a->status == 'terlambat')
                                <span class="badge bg-danger">Terlambat</span>
                            @endif
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="5"
                            class="text-center">
                            Data absensi kosong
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