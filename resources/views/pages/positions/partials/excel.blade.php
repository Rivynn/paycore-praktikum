@php
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=export_gaji_per_jabatan.xls");
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Laporan Data Jabatan</title>

    <style>
        table {
            font-family: arial, sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        td,
        th {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }

        tr:nth-child(even) {
            background-color: #dddddd;
        }
    </style>
</head>

<body>
<h2 style="text-align: center">Laporan Data Jabatan</h2>
<hr>
<table>
    <tr>
        <th>NO.</th>
        <th>NAMA JABATAN</th>
        <th>GAJI POKOK</th>
        <th>TUNJANGAN</th>
        <th>UANG MAKAN</th>
    </tr>
    @php
    $no = 1;
    @endphp
    @foreach ($positions as $position)
    <tr>
        <td>{{ $no++ }}</td>
        <td>{{ $position->name }}</td>
        <td>{{ $position->base_salary}}</td>
        <td>{{ $position->position_allowance }}</td>
        <td>{{ $position->meal_allowance }}</td>
    </tr>
    @endforeach
</table>
</body>

</html>
