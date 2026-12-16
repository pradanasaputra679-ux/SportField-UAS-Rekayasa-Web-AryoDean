<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Lapangan</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #222;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .header p {
            margin: 3px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #555;
            padding: 7px;
            text-align: left;
        }

        th {
            background: #e9eef5;
            text-align: center;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 9px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Laporan Data Lapangan Olahraga</h2>
        <p>Sistem Informasi Manajemen Data Lapangan</p>
        <p>Tanggal Cetak: {{ $tanggalCetak }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Nama Lapangan</th>
                <th width="13%">Jenis</th>
                <th width="20%">Lokasi</th>
                <th width="15%">Kondisi</th>
                <th width="27%">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($sportsFields as $field)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $field->nama_lapangan }}</td>
                    <td>{{ $field->jenis }}</td>
                    <td>{{ $field->lokasi }}</td>
                    <td>{{ $field->kondisi }}</td>
                    <td>{{ $field->deskripsi ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">
                        Belum ada data lapangan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak melalui Sistem Informasi Manajemen Data Lapangan.</p>
    </div>

</body>
</html>
