<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Nilai</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        h3 {
            margin-bottom: 5px;
        }

        .info {
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid #000;
        }

        th, td {
            padding: 6px;
            text-align: left;
        }

        th {
            background: #f2f2f2;
        }

        .center {
            text-align: center;
        }
    </style>
</head>
<body>

    <h3>Rekap Nilai Siswa</h3>

    <div class="info">
        <div>Judul Tugas: {{ $tugas->judul }}</div>
        <div>Kelas: {{ $tugas->kelas->nama_kelas }}</div>
        <div>Mapel: {{ $tugas->mapel->nama_mapel }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="40">No</th>
                <th>Nama Siswa</th>
                <th width="80">Nilai</th>
            </tr>
        </thead>

        <tbody>
            @foreach($data as $d)
            <tr>
                <td class="center">{{ $loop->iteration }}</td>
                <td>{{ $d['nama'] }}</td>
                <td class="center">
                    {{ $d['nilai'] ?? '-' }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>