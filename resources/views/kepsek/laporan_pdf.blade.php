<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Absensi Guru Bulanan</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { border: 1px solid #444; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { margin-bottom: 15px; }
    </style>
</head>
<body>
    <h2>Laporan Absensi Guru - Bulan {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('F Y') }}</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Guru</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Jenis</th>
                <th>Tipe</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($absensi as $i => $absen)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $absen->user->name }}</td>
                    <td>{{ $absen->tanggal->format('d-m-Y') }}</td>
                    <td>{{ substr($absen->jam, 0, 5) }}</td>
                    <td>{{ ucfirst($absen->jenis_absen) }}</td>
                    <td>{{ $absen->tipe_absen ?? '-' }}</td>
                    <td>
                        @if($absen->jenis_absen === 'izin')
                            {{ $absen->alasan ?? '-' }}
                        @elseif($absen->jenis_absen === 'sakit')
                            {{ $absen->surat_sakit ? 'Ada Surat' : 'Tidak Ada Surat' }}
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
