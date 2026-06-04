<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Absensi</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #333;
            margin: 0;
            padding: 20px;
            font-size: 12pt;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 18pt;
            text-transform: uppercase;
        }

        .header p {
            margin: 5px 0 0;
            font-size: 12pt;
        }

        .info-laporan {
            margin-bottom: 20px;
        }

        .info-laporan table {
            border: none;
            width: auto;
        }

        .info-laporan td {
            padding: 3px 10px 3px 0;
            font-weight: bold;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        table.data th,
        table.data td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        table.data th {
            background-color: #f2f2f2;
            text-align: center;
        }

        .text-center {
            text-align: center !important;
        }

        .ttd {
            width: 100%;
            margin-top: 50px;
        }

        .ttd td {
            width: 50%;
            text-align: center;
            border: none;
        }

        @media print {
            body {
                padding: 0;
            }

            @page {
                margin: 2cm;
            }
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>SMK Industri Kreatif Ghama Caraka</h1>
        <p>Laporan Rekapitulasi Kehadiran Siswa Jam Pelajaran</p>
    </div>

    <div class="info-laporan">
        <table>
            <tr>
                <td>Tanggal Laporan</td>
                <td>: {{ \Carbon\Carbon::parse($tanggalCari)->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td>Filter Kelas</td>
                <td>: {{ $kelasCari ? strtoupper($kelasCari) : 'Semua Kelas' }}</td>
            </tr>
        </table>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Waktu Input</th>
                <th width="30%">Nama Siswa</th>
                <th width="10%">Kelas</th>
                <th width="25%">Mata Pelajaran (Guru)</th>
                <th width="15%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporans as $index => $laporan)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $laporan->waktu_swipe }}</td>
                    <td>{{ $laporan->siswa->nama_lengkap ?? '-' }}</td>
                    <td class="text-center">{{ $laporan->siswa->kelas ?? '-' }}</td>
                    <td>
                        {{ $laporan->jadwal->mapel->nama_mapel ?? '-' }}<br>
                        <small>({{ $laporan->jadwal->guru->nama_guru ?? '-' }})</small>
                    </td>
                    <td class="text-center">
                        {{ strtoupper($laporan->status_kehadiran) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data absensi untuk kriteria ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="ttd">
        <tr>
            <td>
                Mengetahui,<br>
                Kepala Program Jurusan<br><br><br><br>
                <strong>...................................</strong>
            </td>
            <td>
                Depok, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
                Petugas / Administrator<br><br><br><br>
                <strong>{{ Auth::user()->name }}</strong>
            </td>
        </tr>
    </table>

    <script>
        window.onload = function () {
            window.print();
        }
    </script>

</body>

</html>