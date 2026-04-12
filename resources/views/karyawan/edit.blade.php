@extends('layouts.app')
@section('content')
<div class="container">
<h2>Edit Karyawan</h2>
<form action="{{ route('karyawan.update', $karyawan->id) }}" method="POST">
@csrf
@method('PUT')
<input type="text" name="name" class="form-control mb-2" placeholder="Nama" value="{{ $karyawan->name }}">
<input type="email" name="email" class="form-control mb-2" placeholder="Email" value="{{ $karyawan->email }}">
<input type="text" name="jabatan" class="form-control mb-2" placeholder="Jabatan" value="{{ $karyawan->jabatan }}">
<input type="text" name="no_hp" class="form-control mb-2" placeholder="No HP" value="{{ $karyawan->no_hp }}">
<button class="btn btn-success">Update</button>
</form>
</div>
@endsection