@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <!-- TITLE -->
    <h1 class="h3 mb-4 text-gray-800">

        Manajemen User

    </h1>





    <!-- SUCCESS -->
    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif





    <!-- BUTTON TAMBAH -->
    <a href="{{ route('admin.user.create') }}"
       class="btn btn-primary mb-3">

        <i class="fas fa-plus"></i>

        Tambah User

    </a>





    <!-- CARD -->
    <div class="card shadow">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead class="table-light">

                        <tr>

                            <th width="5%">
                                No
                            </th>

                            <th>
                                Nama
                            </th>

                            <th>
                                Email
                            </th>

                            <th>
                                Role
                            </th>

                            <th width="15%">
                                Aksi
                            </th>

                        </tr>

                    </thead>





                    <tbody>

                        @forelse($users as $u)

                        <tr>

                            <!-- NO -->
                            <td>

                                {{ $loop->iteration }}

                            </td>





                            <!-- NAMA -->
                            <td>

                                {{ $u->name }}

                            </td>





                            <!-- EMAIL -->
                            <td>

                                {{ $u->email }}

                            </td>





                            <!-- ROLE -->
                            <td>

                                @foreach($u->getRoleNames() as $role)

                                    <span class="badge bg-primary text-white">

                                        {{ strtoupper($role) }}

                                    </span>

                                @endforeach

                            </td>





                            <!-- AKSI -->
                            <td>

                                <!-- EDIT -->
                                <a href="{{ route('admin.user.edit', $u->id) }}"
                                   class="btn btn-warning btn-sm">

                                    <i class="fas fa-edit"></i>

                                </a>





                                <!-- DELETE -->
                                <form action="{{ route('admin.user.delete', $u->id) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin hapus user?')">

                                        <i class="fas fa-trash"></i>

                                    </button>

                                </form>

                            </td>

                        </tr>





                        @empty

                        <tr>

                            <td colspan="5"
                                class="text-center">

                                Data user kosong

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection