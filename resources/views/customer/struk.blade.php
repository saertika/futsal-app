<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembayaran</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; font-size: 14px; }
        .text-center { text-align: center; }
        .line { border-top: 1px dashed #000; margin: 10px 0; }
        table { width: 100%; }
        .bold { font-weight: bold; }
    </style>
</head>
<body>
    <div class="text-center">
        <h2 style="margin:0;">FUTSAL APP PALEMBANG</h2>
        <p>Bukti Pembayaran Sah</p>
    </div>

    <div class="line"></div>

    <table>
        <tr><td>Kode</td><td>: FUT-{{ $booking->id }}</td></tr>
        <tr><td>Nama Tim</td><td>: {{ $booking->nama_pemesan }}</td></tr>
        <tr><td>Tanggal</td><td>: {{ \Carbon\Carbon::parse($booking->jam_mulai)->format('d/m/Y') }}</td></tr>
        <tr><td>Lapangan</td><td>: {{ $booking->lapangan }}</td></tr>
        <tr><td>Status</td><td class="bold">: {{ $booking->foto_lapangan == 'verified' ? 'LUNAS' : 'PENDING' }}</td></tr>
    </table>

    <div class="line"></div>

    

    <div class="line"></div>

    <div class="text-center" style="margin-top: 20px;">
        <p>Terima kasih sudah main!<br>Simpan struk ini sebagai bukti masuk.</p>
    </div>
</body>
</html>