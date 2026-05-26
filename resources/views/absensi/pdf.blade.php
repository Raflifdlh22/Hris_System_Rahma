<!DOCTYPE html>
<html>

<head>

    <title>
        Laporan Absensi
    </title>





    <style>

        body{
            font-family: sans-serif;
        }

        h2{
            text-align: center;
            margin-bottom: 20px;
        }

        table{
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td{
            border: 1px solid #000;
        }

        th{
            background: #f2f2f2;
        }

        th, td{
            padding: 10px;
            font-size: 12px;
            text-align: center;
        }

    </style>

</head>

<body>





<h2>
    LAPORAN ABSENSI KARYAWAN
</h2>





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
                {{ ucfirst($a->status) }}
            </td>

        </tr>

        @endforeach

    </tbody>

</table>

</body>
</html>