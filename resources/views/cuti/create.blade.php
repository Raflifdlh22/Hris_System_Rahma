@extends('layouts.app')

@section('content')
<div class="container">

<h3>Pengajuan Cuti</h3>

<form action="{{ route('cuti.store') }}" method="POST">
@csrf

<div class="mb-3">
    <label>Nama Karyawan</label>
    <select name="karyawan_id" class="form-control">
        <option value="">-- Pilih Karyawan --</option>
        @foreach($karyawans as $k)
            <option value="{{ $k->id }}">{{ $k->nama }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Tanggal Mulai Cuti</label>
    <input type="date" name="tanggal_mulai" class="form-control">
    <small class="text-muted">Pilih tanggal mulai cuti</small>
</div>

<div class="mb-3">
    <label>Tanggal Selesai Cuti</label>
    <input type="date" name="tanggal_selesai" class="form-control">
    <small class="text-muted">Pilih tanggal terakhir cuti</small>
</div>

<div class="mb-3">
    <label>Alasan Cuti</label>
    <textarea name="alasan" class="form-control" placeholder="Contoh: Cuti keluarga, sakit, dll"></textarea>
</div>

<button class="btn btn-primary">Ajukan Cuti</button>

</form>
</div>
@endsection