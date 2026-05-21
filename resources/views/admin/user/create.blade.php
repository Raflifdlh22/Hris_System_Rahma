@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Tambah User
    </h1>



    <!-- ERROR -->
    @if ($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif




    <div class="card shadow">

        <div class="card-body">

            <form action="{{ route('admin.user.store') }}"
                  method="POST">

                @csrf



                <!-- NAMA -->
                <div class="mb-3">

                    <label>Nama</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           placeholder="Masukkan nama">

                </div>



                <!-- EMAIL -->
                <div class="mb-3">

                    <label>Email</label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="Masukkan email">

                </div>



                <!-- JABATAN -->
                <div class="mb-3">

                    <label>Jabatan</label>

                    <input type="text"
                           name="jabatan"
                           class="form-control"
                           placeholder="Contoh: Staff HRD">

                </div>



                <!-- ROLE -->
                <div class="mb-3">

                    <label>Role</label>

                    <select name="role"
                            class="form-control">

                        <option value="">
                            -- Pilih Role --
                        </option>

                        @foreach($roles as $role)

                            <option value="{{ $role->name }}">

                                {{ strtoupper($role->name) }}

                            </option>

                        @endforeach

                    </select>

                </div>



                <!-- PASSWORD -->
<div class="mb-3">

    <label>Password</label>

    <input type="password"
           name="password"
           class="form-control"
           placeholder="Masukkan password">

</div>



                <button class="btn btn-primary">

                    <i class="fas fa-save"></i>

                    Simpan User

                </button>

            </form>

        </div>

    </div>

</div>

@endsection