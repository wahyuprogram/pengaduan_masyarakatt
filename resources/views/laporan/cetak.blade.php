<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Pengaduan Masyarakat</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h2, .header h3 { margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table, th, td { border: 1px solid #333; }
        th, td { padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .footer { text-align: right; margin-top: 30px; }
    </style>
</head>
<body>

    <div class="header">
        <h2>Sistem Pengaduan Masyarakat</h2>
        <h3>Laporan Rekapitulasi Pengaduan</h3>
        <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="20%">Nama Pelapor</th>
                <th width="45%">Isi Laporan</th>
                <th width="15%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pengaduans as $key => $item)
            <tr>
                <td style="text-align: center;">{{ $key + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tg_pengaduan)->format('d-m-Y') }}</td>
                <td>{{ $item->pelapor->nama }} <br> <small>(NIK: {{ $item->pelapor->nik }})</small></td>
                <td>{{ $item->isi_laporan }}</td>
                <td>{{ strtoupper($item->status == '0' ? 'Menunggu' : $item->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Mengetahui,</p>
        <br><br><br>
        <p><strong>{{ auth()->user()->nama }}</strong></p>
        <p>Administrator</p>
    </div>

    <script>
        window.print();
    </script>
</body>
</html>