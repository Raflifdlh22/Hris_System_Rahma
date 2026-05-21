@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <!-- TITLE -->
    <h1 class="h3 mb-4 text-gray-800">
        Profile Saya
    </h1>





    <!-- SUCCESS -->
    @if(session('status'))

        <div class="alert alert-success">

            Profile berhasil diperbarui

        </div>

    @endif






    <!-- CARD -->
    <div class="card shadow">

        <div class="card-body">

            <form method="POST"
                  action="{{ route('profile.update') }}">

                @csrf
                @method('PATCH')





                <!-- NAMA -->
                <div class="mb-3">

                    <label>
                        Nama
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $user->name) }}">

                </div>






                <!-- EMAIL -->
                <div class="mb-3">

                    <label>
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email', $user->email) }}">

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






                <!-- BUTTON -->
                <button type="submit"
                        class="btn btn-primary">

                    <i class="fas fa-save"></i>

                    Update Profile

                </button>

            </form>

        </div>

    </div>

</div>

@endsection