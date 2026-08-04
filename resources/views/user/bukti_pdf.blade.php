<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bukti Pendaftaran Santri Baru</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header img { float: left; width: 70px; height: auto; margin-right: 15px; }
        .header h2, .header h3, .header p { margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { width: 30%; background: #f2f2f2; }
        .footer { margin-top: 30px; text-align: right; }
        .note { margin-top: 20px; font-style: italic; }
        .clearfix { clear: both; }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('images/logo/logo.png') }}" alt="Logo">
        <div>
            <h2>Pondok Pesantren Al-Fattah</h2>
            <h3>Bukti Pendaftaran Santri Baru</h3>
            <p>Tahun Ajaran {{ date('Y') }}/{{ date('Y')+1 }}</p>
        </div>
        <div class="clearfix"></div>
    </div>

    <p style="text-align:center;">
        Dengan ini menyatakan bahwa:
    </p>

    <table>
        <tr>
            <th>Nama Lengkap</th>
            <td>{{ $dataPendaftar->nama_lengkap }}</td>
        </tr>
        <tr>
            <th>NIK</th>
            <td>{{ $dataPendaftar->nik }}</td>
        </tr>
        <tr>
            <th>Tempat, Tanggal Lahir</th>
            <td>{{ $dataPendaftar->tempat_lahir }}, {{ \Carbon\Carbon::parse($dataPendaftar->tanggal_lahir)->format('d-m-Y') }}</td>
        </tr>
        <tr>
            <th>Jenis Kelamin</th>
            <td>{{ $dataPendaftar->jenis_kelamin }}</td>
        </tr>
        <tr>
            <th>Alamat</th>
            <td>{{ $dataPendaftar->alamat }}</td>
        </tr>
        <tr>
            <th>Nama Ayah</th>
            <td>{{ $dataPendaftar->nama_ayah }}</td>
        </tr>
        <tr>
            <th>Nama Ibu</th>
            <td>{{ $dataPendaftar->nama_ibu }}</td>
        </tr>
    </table>

    <p class="note">
        Telah resmi terdaftar sebagai <strong>Calon Santri Baru Pondok Pesantren Al-Fattah</strong>.
        Harap simpan bukti ini sebagai arsip pendaftaran.
    </p>

    <div class="footer">
        Tangerang, {{ now()->format('d-m-Y') }} <br><br><br>
        <strong>Panitia psb</strong>
    </div>
</body>
</html>
