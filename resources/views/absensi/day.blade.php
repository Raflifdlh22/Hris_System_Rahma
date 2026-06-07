@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <!-- TITLE -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="mb-0">
            Monitoring Absensi Harian
        </h3>





        <!-- BUTTON EXPORT -->
        <div>

            @if(auth()->user()->hasRole('admin'))

                <a href="{{ route('admin.laporan.pdf') }}"
                   class="btn btn-danger shadow-sm">

                    <i class="fas fa-file-pdf"></i>

                    Export PDF

                </a>

            @endif





            @if(auth()->user()->hasRole('manager'))

                <a href="{{ route('manager.laporan.pdf') }}"
                   class="btn btn-danger shadow-sm">

                    <i class="fas fa-file-pdf"></i>

                    Export PDF

                </a>

            @endif

        </div>

    </div>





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

                <i class="fas fa-search"></i>

                Filter

            </button>

        </div>

    </form>





    <!-- TABLE -->
    <div class="card shadow border-0">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered align-middle">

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
                                         class="rounded shadow-sm">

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

</div>

@endsection
