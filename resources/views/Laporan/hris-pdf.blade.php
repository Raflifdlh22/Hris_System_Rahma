<!DOCTYPE html>
<html>

<head>

    <title>
        Laporan HRIS
    </title>

    <style>

        body{
            font-family: sans-serif;
        }

        h2{
            text-align: center;
            margin-bottom: 20px;
        }

        h3{
            margin-top: 30px;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table, th, td{
            border: 1px solid black;
        }

        th{
            background: #f2f2f2;
        }

        th, td{
            padding: 8px;
            font-size: 12px;
            text-align: center;
        }

    </style>

</head>

<body>

<h2>
    LAPORAN HRIS KARYAWAN
</h2>






<!-- ===================================== -->
<!-- DATA ABSENSI -->
<!-- ===================================== -->
<h3>
    Data Absensi
</h3>

<table>

    <thead>

        <tr>

            <th>No</th>
            <th>Nama</th>
            <th>Tanggal</th>
            <th>Jam Masuk</th>
            <th>Status</th>

        </tr>

    </thead>





    <tbody>

        @foreach($absensis as $a)

        <tr>

            <td>
                {{ $loop->iteration }}
            </td>

            <td>
                {{ $a->user->name ?? '-' }}
            </td>

            <td>
                {{ $a->tanggal }}
            </td>

            <td>
                {{ $a->jam_masuk }}
            </td>

            <td>
                {{ strtoupper($a->status) }}
            </td>

        </tr>

        @endforeach

    </tbody>

</table>








<!-- ===================================== -->
<!-- DATA CUTI -->
<!-- ===================================== -->
<h3>
    Data Cuti
</h3>

<table>

    <thead>

        <tr>

            <th>No</th>
            <th>Nama</th>
            <th>Tanggal Mulai</th>
            <th>Tanggal Selesai</th>
            <th>Alasan</th>
            <th>Status</th>

        </tr>

    </thead>





    <tbody>

        @foreach($cutis as $c)

        <tr>

            <td>
                {{ $loop->iteration }}
            </td>

            <td>
                {{ $c->user->name ?? '-' }}
            </td>

            <td>
                {{ $c->tanggal_mulai }}
            </td>

            <td>
                {{ $c->tanggal_selesai }}
            </td>

            <td>
                {{ $c->alasan }}
            </td>

            <td>
                {{ strtoupper($c->status) }}
            </td>

        </tr>

        @endforeach

    </tbody>

</table>

</body>
</html>