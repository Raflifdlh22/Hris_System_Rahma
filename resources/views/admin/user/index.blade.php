@extends('layouts.app')

@section('content')
<div class="container">

<h3>Data User</h3>

<a href="{{ route('admin.user.create') }}" class="btn btn-primary mb-3">+ Tambah User</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Email</th>
</tr>

@foreach($users as $u)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $u->name }}</td>
    <td>{{ $u->email }}</td>
</tr>
@endforeach

</table>

</div>
@endsection