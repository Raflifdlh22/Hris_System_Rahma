@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <!-- TITLE -->
    <h1 class="h3 mb-4 text-gray-800">

        Edit User

    </h1>





    <!-- ERROR -->
    @if($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>

                        {{ $error }}

                    </li>

                @endforeach

            </ul>

        </div>

    @endif





    <div class="card shadow">

        <div class="card-body">

            <form action="{{ route('admin.user.update', $user->id) }}"
                  method="POST">

                @csrf
                @method('PUT')





                <!-- NAMA -->
                <div class="mb-3">

                    <label>
                        Nama
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ $user->name }}">

                </div>





                <!-- EMAIL -->
                <div class="mb-3">

                    <label>
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ $user->email }}">

                </div>





                <!-- PASSWORD -->
                <div class="mb-3">

                    <label>
                        Password Baru
                    </label>

                    <input type="password"
                           name="password"
                           class="form-control">

                    <small class="text-muted">

                        Kosongkan jika tidak ingin mengganti password

                    </small>

                </div>





                <!-- JABATAN -->
                <div class="mb-3">

                    <label>
                        Jabatan
                    </label>

                    <input type="text"
                           name="jabatan"
                           class="form-control"
                           value="{{ $karyawan->jabatan ?? '' }}">

                </div>





                <!-- ROLE -->
                <div class="mb-3">

                    <label>
                        Role
                    </label>

                    <select name="role"
                            class="form-control">

                        @foreach($roles as $role)

                            <option value="{{ $role->name }}"

                                {{ $user->hasRole($role->name) ? 'selected' : '' }}>

                                {{ strtoupper($role->name) }}

                            </option>

                        @endforeach

                    </select>

                </div>





                <!-- BUTTON -->
                <button class="btn btn-primary">

                    <i class="fas fa-save"></i>

                    Update User

                </button>





                <a href="{{ route('admin.user.index') }}"
                   class="btn btn-secondary">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

@endsection