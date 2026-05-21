@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h3 class="mb-4">
        Monitoring Absensi Harian
    </h3>



    <!-- FILTER -->
    <form method="GET"
          class="row mb-4">

        <div class="col-md-3">

            <input type="date"
                   name="tanggal"
                   class="form-control"
                   value="{{ request('tanggal') }}">

        </div>

        <div class="col-md-2">

            <button class="btn btn-primary">

                Filter

            </button>

        </div>

    </form>



    <!-- TABLE -->
    <div class="card shadow border-0">

        <div class="card-body">

            <table class="table table-bordered">

                <thead class="table-primary">

                    <tr>

                        <th>No</th>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
                        <th>Foto</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($absensis as $a)

                    <tr>

                        <td>
                            {{ $loop->iteration }}
                        </td>

                        <td>
                            {{ $a->user->name ?? '-' }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($a->tanggal)->format('d M Y') }}
                        </td>

                        <td>
                            {{ $a->jam_masuk }}
                        </td>

                        <td>
                            {{ $a->latitude }}
                        </td>

                        <td>
                            {{ $a->longitude }}
                        </td>

                        <td>

                            @if($a->foto)

                                <img src="{{ asset('storage/' . $a->foto) }}"
                                     width="70"
                                     class="rounded">

                            @else

                                -

                            @endif

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="7"
                            class="text-center">

                            Tidak ada data absensi

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection