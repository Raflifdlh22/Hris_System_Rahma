@extends('layouts.app')

@section('content')

<div class="container-fluid">

<h3>Data Pengajuan Cuti</h3>



<table class="table table-bordered">

    <thead>

        <tr>

            <th>No</th>
            <th>Nama</th>
            <th>Tanggal Mulai</th>
            <th>Tanggal Selesai</th>
            <th>Durasi</th>
            <th>Alasan</th>
            <th>Status</th>

            {{-- HANYA MANAGER --}}
            @if(auth()->user()->hasRole('manager'))

                <th>Aksi</th>

            @endif

        </tr>

    </thead>





    <tbody>

        @foreach($cutis as $c)

        <tr>

            <!-- NO -->
            <td>{{ $loop->iteration }}</td>



            <!-- NAMA -->
            <td>{{ $c->user->name ?? '-' }}</td>



            <!-- TANGGAL -->
            <td>

                {{ \Carbon\Carbon::parse($c->tanggal_mulai)->format('d M Y') }}

            </td>

            <td>

                {{ \Carbon\Carbon::parse($c->tanggal_selesai)->format('d M Y') }}

            </td>



            <!-- DURASI -->
            <td>

                {{ \Carbon\Carbon::parse($c->tanggal_mulai)->diffInDays($c->tanggal_selesai) + 1 }}

                hari

            </td>



            <!-- ALASAN -->
            <td>{{ $c->alasan }}</td>



            <!-- STATUS -->
            <td>

                @if($c->status == 'pending')

                    <span class="badge bg-warning text-dark">

                        Pending

                    </span>

                @elseif($c->status == 'disetujui')

                    <span class="badge bg-success">

                        Disetujui

                    </span>

                @elseif($c->status == 'ditolak')

                    <span class="badge bg-danger">

                        Ditolak

                    </span>

                @endif

            </td>



            {{-- HANYA MANAGER --}}
            @if(auth()->user()->hasRole('manager'))

            <td>

                @if($c->status == 'pending')

                    <!-- APPROVE -->
                    <a href="{{ route('cuti.approve', $c->id) }}"
                       class="btn btn-success btn-sm">

                        Approve

                    </a>



                    <!-- REJECT -->
                    <a href="{{ route('cuti.reject', $c->id) }}"
                       class="btn btn-danger btn-sm">

                        Reject

                    </a>

                @else

                    -

                @endif

            </td>

            @endif

        </tr>

        @endforeach

    </tbody>

</table>

</div>

@endsection