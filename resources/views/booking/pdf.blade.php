<!DOCTYPE html>
<html>
<head>
    <title>Laporan Booking Futsal</title>
    <style>
        @page { size: A4; margin: 2cm; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #444; padding-bottom: 10px; }
        .header h1 { margin: 0; text-transform: uppercase; font-size: 20px; }
        .header p { margin: 5px 0 0; font-size: 14px; color: #666; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #f2f2f2; color: #444; font-weight: bold; text-align: center; border: 1px solid #ddd; padding: 10px; }
        td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        
        .status-lunas { color: #15803d; font-weight: bold; }
        .status-pending { color: #b91c1c; font-weight: bold; }
        
        .footer { margin-top: 50px; text-align: right; }
        .signature { margin-top: 80px; font-weight: bold; text-decoration: underline; }
    </style>
</head>
<body>

    <div class="header">
        <h1>LAPORAN TRANSAKSI BOOKING FUTSAL</h1>
        <p>Sistem Informasi Manajemen</p>
    </div>

    <p>Tanggal Cetak: {{ date('d F Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Booking</th>
                <th>Nama Team</th>
                <th>Jadwal & Jam</th>
                <th>Total Bayar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @php $totalOmzet = 0; @endphp
            @foreach($booking as $key => $b)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>FUT-{{ $b->id }}</td>
                <td style="text-align: left;">{{ $b->nama_pemesan }}</td>
                <td>{{ \Carbon\Carbon::parse($b->jam_mulai)->format('d/m/Y | H:i') }}</td>
                <td>Rp {{ number_format($b->total_bayar, 0, ',', '.') }}</td>
                <td>
                    <span class="{{ $b->foto_lapangan ? 'status-lunas' : 'status-pending' }}">
                        {{ $b->foto_lapangan ? 'LUNAS' : 'PENDING' }}
                    </span>
                </td>
            </tr>
            @php $totalOmzet += $b->total_bayar; @endphp
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #f9f9f9; font-weight: bold;">
                <td colspan="4" style="text-align: right;">TOTAL PENDAPATAN :</td>
                <td colspan="2">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Palembang, {{ date('d F Y') }}</p>
        <p>Admin Operasional,</p>
        <div class="signature">Sartika Ester Nababan</div>
    </div>

</body>
</html>