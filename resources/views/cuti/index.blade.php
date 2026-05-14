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
    <th>Aksi</th>
</tr>
</thead>

<tbody>
@foreach($cutis as $c)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $c->karyawan->name ?? '-' }}</td>
    <td>{{ \Carbon\Carbon::parse($c->tanggal_mulai)->format('d M Y') }}</td>
    <td>{{ \Carbon\Carbon::parse($c->tanggal_selesai)->format('d M Y') }}</td>

    <td>
        {{ \Carbon\Carbon::parse($c->tanggal_mulai)->diffInDays($c->tanggal_selesai) + 1 }} hari
    </td>
    <td>{{ $c->alasan }}</td>
    <td>
        @if($c->status == 'pending')
            <span class="badge bg-warning">Pending</span>
        @elseif($c->status == 'disetujui')
            <span class="badge bg-success">Disetujui</span>
        @else
            <span class="badge bg-danger">Ditolak</span>
        @endif
    </td>
    <td>
        @if($c->status == 'pending')
            <a href="{{ route('cuti.approve', $c->id) }}" class="btn btn-success btn-sm">Approve</a>
            <a href="{{ route('cuti.reject', $c->id) }}" class="btn btn-danger btn-sm">Reject</a>
        @endif
    </td>
</tr>
@endforeach
</tbody>
</table>

</div>
@endsection