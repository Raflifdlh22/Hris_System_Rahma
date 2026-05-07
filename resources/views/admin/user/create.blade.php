@extends('layouts.app')

@section('content')
<div class="container">

<h3>Tambah User (Pegawai)</h3>

<form action="{{ route('admin.user.store') }}" method="POST">
@csrf

<div class="mb-2">
    <label>Nama</label>
    <input type="text" name="name" class="form-control">
</div>

<div class="mb-2">
    <label>Email</label>
    <input type="email" name="email" class="form-control">
</div>

<div class="mb-2">
    <label>Jabatan</label>
    <input type="text" name="jabatan" class="form-control">
</div>

<button class="btn btn-success">Simpan</button>

</form>

</div>
@endsection