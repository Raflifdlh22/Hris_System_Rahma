@extends('layouts.app')

@section('content')

<div class="container">

    <h3>Pengajuan Cuti</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('pegawai.cuti.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Tanggal Mulai</label>
            <input type="date"
                   name="tanggal_mulai"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Tanggal Selesai</label>
            <input type="date"
                   name="tanggal_selesai"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Alasan Cuti</label>
            <textarea name="alasan"
            class="form-control"></textarea>
        </div>

        <button class="btn btn-primary">
            Ajukan Cuti
        </button>

    </form>

</div>

@endsection