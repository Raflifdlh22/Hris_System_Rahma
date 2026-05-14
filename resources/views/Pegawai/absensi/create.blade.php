@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Absensi GPS
    </h1>


    <!-- alert -->
    @if(session('error'))

        <div class="alert alert-danger">
            {{ session('error') }}
        </div>

    @endif


    @if($errors->any())

        <div class="alert alert-danger">

            <ul>

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif



    <div class="card shadow">

        <div class="card-body">

            <form action="{{ route('pegawai.absensi.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf


                <!-- GPS -->
                <input type="hidden"
                    name="latitude"
                    id="latitude">

                <input type="hidden"
                    name="longitude"
                    id="longitude">



                <!-- lokasi -->
                <div class="mb-3">

                    <label class="form-label">
                        Lokasi GPS
                    </label>

                    <input type="text"
                        id="lokasi"
                        class="form-control"
                        readonly>

                </div>



                <!-- foto -->
                <div class="mb-3">

                    <label class="form-label">
                        Selfie Kamera
                    </label>

                    <input type="file"
                        name="foto"
                        accept="image/*"
                        capture="user"
                        class="form-control">

                    <small class="text-muted">

                        Gunakan kamera depan untuk selfie absensi

                    </small>

                </div>



                <!-- tombol -->
                <button class="btn btn-primary">

                    <i class="fas fa-check"></i>

                    Absen Sekarang

                </button>

            </form>

        </div>

    </div>

</div>



<!-- GPS SCRIPT -->
<script>

navigator.geolocation.getCurrentPosition(

    function(position){

        document.getElementById('latitude').value =
            position.coords.latitude;

        document.getElementById('longitude').value =
            position.coords.longitude;

        document.getElementById('lokasi').value =
            position.coords.latitude +
            ', ' +
            position.coords.longitude;
    },

    function(error){

        alert('GPS gagal diakses');

    }

);

</script>

@endsection