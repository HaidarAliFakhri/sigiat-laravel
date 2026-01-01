<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Kegiatan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #eee;
        }
    </style>
</head>
<body>

<h2>LAPORAN KEGIATAN</h2>
<p>Nama User: {{ $user->name }}</p>
<p>Tanggal Cetak: {{ now()->format('d-m-Y') }}</p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Tanggal</th>
            <th>Lokasi</th>
            <th>Deskripsi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($kegiatans as $i => $k)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $k->judul }}</td>
            <td>{{ $k->tanggal }}</td>
            <td>{{ $k->lokasi }}</td>
            <td>{{ $k->deskripsi }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
