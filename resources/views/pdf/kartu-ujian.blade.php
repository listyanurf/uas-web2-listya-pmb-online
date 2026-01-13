<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kartu Ujian PMB</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .container { margin-top: 15px; }
        table { width:100%; border-collapse: collapse; }
        td { padding:6px; vertical-align: top; }
        .border td { border:1px solid #000; }
        .foto { width:120px; height:160px; border:1px solid #000; object-fit: cover; }
        .qr { margin-top:20px; text-align:right; }
    </style>
</head>
<body>

{{-- HEADER --}}
<div class="header">
    <h2>UNIVERSITAS MA'SOEM</h2>
    <p>Jl. Raya Cipacing No.22, Cipacing, Kecamatan Jatinangor, Kabupaten Sumedang — Telp (021) 123456</p>
    <h3>KARTU UJIAN PMB</h3>
</div>

<div class="container">

<table>
    <tr>
        <td width="70%">
            <table class="border">
                <tr>
                    <td width="35%">Nama</td>
                    <td>: {{ $mhs->nama }}</td>
                </tr>
                <tr>
                    <td>NIK</td>
                    <td>: {{ $mhs->nik }}</td>
                </tr>
                <tr>
                    <td>Prodi</td>
                    <td>: {{ $mhs->prodi->nama_prodi }}</td>
                </tr>
                <tr>
                    <td>Angkatan</td>
                    <td>: {{ $mhs->angkatan }}</td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td>: {{ strtoupper($mhs->status) }}</td>
                </tr>
            </table>
        </td>

        <td width="30%" align="center">
            @if($mhs->foto)
                <img src="{{ public_path('storage/'.$mhs->foto) }}" class="foto">
            @else
                <div class="foto" style="line-height:160px;">Foto</div>
            @endif
        </td>
    </tr>
</table>

<table class="border" style="margin-top:15px;">
    <tr>
        <td><b>Tanggal Ujian</b></td>
        <td>: 20 Juli 2026</td>
    </tr>
    <tr>
        <td><b>Waktu</b></td>
        <td>: 08.00 - 10.00 WIB</td>
    </tr>
    <tr>
        <td><b>Lokasi</b></td>
        <td>: Gedung A - Ruang 101</td>
    </tr>
</table>

</div>

</body>
</html>
