@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Riwayat Absensi
    </h1>

    <!-- tombol absen -->
    <a href="{{ route('pegawai.absensi.create') }}"
       class="btn btn-primary mb-3">

        <i class="fas fa-map-marker-alt"></i>

        Absen Sekarang
    </a>


    <!-- alert sukses -->
    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif



    <div class="card shadow mb-4">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead>

                        <tr>

                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Jarak</th>
                            <th>Status</th>
                            <th>Foto</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($absensis as $a)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($a->tanggal)->format('d M Y') }}
                            </td>

                            <td>
                                {{ $a->jam_masuk }}
                            </td>

                            <td>
                                {{ round($a->jarak) }} meter
                            </td>

                            <td>

                                @if($a->status == 'hadir')

                                    <span class="badge bg-success">
                                        Hadir
                                    </span>

                                @elseif($a->status == 'telat')

                                    <span class="badge bg-warning">
                                        Telat
                                    </span>

                                @else

                                    <span class="badge bg-danger">
                                        Izin
                                    </span>

                                @endif

                            </td>

                            <td>

                                <img src="{{ asset('storage/'.$a->foto) }}"
                                     width="80"
                                     class="img-thumbnail">

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="6"
                                class="text-center">

                                Belum ada data absensi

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