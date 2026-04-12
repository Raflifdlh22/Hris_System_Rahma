@extends('layouts.app')

@section('content')

<div class="row">

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <h5>Total Karyawan</h5>
                <h3>{{ $totalKaryawan ?? 0 }}</h3>
            </div>
        </div>
    </div>

</div>

@endsection