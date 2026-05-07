@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Dashboard Pegawai
    </h1>

    <div class="card shadow">
        <div class="card-body">

            Selamat datang,
            <b>{{ auth()->user()->name }}</b>

        </div>
    </div>

</div>

@endsection