@extends('layouts.app')
@section('content')

<div class="container-fluid">
    <h3 class="mb-4">Absensi Pegawai</h3>

{{-- SUCCESS --}}
@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

{{-- ERROR --}}
@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif


<div class="card shadow">
    <div class="card-body">
        <form action="{{ route('pegawai.absensi.store') }}"  method="POST"
        enctype="multipart/form-data">
        
        @csrf 
        
        <!-- GPS -->
        <input type="hidden" name="latitude" id="latitude">
        <input type="hidden" name="longitude" id="longitude">
        
        {{-- lokasi --}}
        
        <div class="mb-3">
            <label>Lokasi Saat Ini</label>
            <input type="text" id="lokasi" class="form-control"readonly>
        </div>
        
        <!-- FOTO -->
        <div class="mb-3">
            <label>Foto Selfie</label>
            <input type="file" name="foto_masuk" accept="image/*" capture="user" class="form-control">
        </div>
        
        <button class="btn btn-primary">
            Absen Masuk
        </button>
        </form>
    </div>
</div>


<script>

navigator.geolocation.getCurrentPosition(function(position) {
    let lat = position.coords.latitude;
    let long = position.coords.longitude;

    document.getElementById('latitude').value = lat;

    document.getElementById('longitude').value = long;
    
    document.getElementById('lokasi').value =
    lat + ', ' + long;

},
function(error) {
    console.error('Error mendapatkan lokasi: ', error);
    alert('Gagal mendapatkan lokasi. Pastikan GPS diaktifkan dan izinkan akses lokasi.');
}
);

</script>

@endsection