<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        table{
            width:100%;
            border-collapse: collapse;
            margin-top:20px;
        }

        table, th, td{
            border:1px solid black;
        }

        th, td{
            padding:8px;
            text-align:center;
        }

        h2{
            text-align:center;
            margin-bottom:20px;
        }
    </style>
</head>
<body onload="window.print()">

<h2>Laporan Data Work Order</h2>

<table>
    <tr>
        <th>No</th>
        <th>Pelanggan</th>
        <th>Teknisi</th>
        <th>ODP</th>
        <th>Status</th>
        <th>Tanggal</th>
    </tr>

    @foreach($laporan as $no => $row)
    <tr>
        <td>{{ $no + 1 }}</td>
        <td>{{ $row->pelanggan->nama ?? '-' }}</td>
        <td>{{ $row->teknisi->nama ?? '-' }}</td>
        <td>{{ $row->odp->nama_odp ?? '-' }}</td>
        <td>{{ $row->status }}</td>
        <td>{{ date('d-m-Y', strtotime($row->created_at)) }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>