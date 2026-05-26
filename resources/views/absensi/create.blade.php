@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <!-- TITLE -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">

        <h1 class="h3 mb-0 text-gray-800">

            Presensi Pegawai

        </h1>





        <!-- BUTTON DATA ABSENSI -->
        <a href="{{ route('pegawai.absensi.index') }}"
           class="btn btn-info shadow-sm">

            <i class="fas fa-list"></i>

            Data Absensi

        </a>

    </div>






    <!-- SUCCESS -->
    @if(session('success'))

        <div class="alert alert-success shadow-sm">

            {{ session('success') }}

        </div>

    @endif






    <!-- ERROR -->
    @if(session('error'))

        <div class="alert alert-danger shadow-sm">

            {{ session('error') }}

        </div>

    @endif






    <!-- CARD -->
    <div class="card shadow border-0">

        <div class="card-header bg-primary text-white">

            <h6 class="m-0 font-weight-bold">

                Form Absensi

            </h6>

        </div>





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






                <!-- LOKASI -->
                <div class="mb-3">

                    <label class="font-weight-bold">

                        Lokasi Saat Ini

                    </label>

                    <input type="text"
                           id="lokasi"
                           class="form-control bg-light"
                           readonly>

                </div>






                <!-- FOTO -->
                <div class="mb-4">

                    <label class="font-weight-bold">

                        Foto Selfie

                    </label>

                    <input type="file"
                           name="foto_masuk"
                           accept="image/*"
                           capture="user"
                           class="form-control">

                    <small class="text-muted">

                        Gunakan kamera depan untuk selfie absensi

                    </small>

                </div>






                <!-- BUTTON -->
                <button type="submit"
                        class="btn btn-primary shadow-sm">

                    <i class="fas fa-camera"></i>

                    Absen Masuk

                </button>

            </form>

        </div>

    </div>

</div>






<!-- GPS SCRIPT -->
<script>

navigator.geolocation.getCurrentPosition(

    function(position)
    {
        let lat = position.coords.latitude;

        let long = position.coords.longitude;





        document.getElementById('latitude').value = lat;

        document.getElementById('longitude').value = long;





        document.getElementById('lokasi').value =
            lat + ', ' + long;
    },





    function(error)
    {
        console.error(
            'Error mendapatkan lokasi:',
            error
        );

        alert(
            'Gagal mendapatkan lokasi. Pastikan GPS aktif dan izin lokasi diberikan.'
        );
    }

);

</script>

@endsection