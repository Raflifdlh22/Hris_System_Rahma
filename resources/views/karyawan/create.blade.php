@extends('layouts.app')

@section('content')
<div class="container">

<h2>Tambah Karyawan</h2>

<form action="{{ route('karyawan.store') }}" method="POST">
@csrf

<input type="text" name="name" class="form-control mb-2" placeholder="Nama">
<input type="email" name="email" class="form-control mb-2" placeholder="Email">
<input type="text" name="jabatan" class="form-control mb-2" placeholder="Jabatan">
<input type="text" name="no_hp" class="form-control mb-2" placeholder="No HP">

<button class="btn btn-success">Simpan</button>

</form>
</div>
@endsection