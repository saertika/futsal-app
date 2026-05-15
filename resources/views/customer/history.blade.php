<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<div style="font-family: 'Inter', sans-serif; background-color: #f8fafc; min-height: 100vh; padding: 20px;">
    
    <div style="margin-bottom: 20px;">
        <h2 style="font-size: 18px; font-weight: 700; color: #1e293b; text-align: center; text-transform: uppercase;">
            Riwayat Transaksi
        </h2>
    </div>

    <div style="background-color: #fae8ff; border-radius: 12px; padding: 15px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; border: 1px solid #f5d0fe;">
        <span style="font-size: 20px;">🤔</span>
        <p style="font-size: 12px; color: #701a75; margin: 0; line-height: 1.4;">
            Sistem sedang menyinkronkan riwayat transaksi kamu. Data tampil secara real-time. <b>Stay chill ya!</b>
        </p>
    </div>

    <div style="display: flex; flex-direction: column; gap: 12px;">
        @forelse($booking as $b)
        <div style="background-color: white; border-radius: 15px; padding: 16px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; border-left: 5px solid {{ $b->foto_lapangan == 'verified' ? '#22c55e' : '#f59e0b' }};">
            
            <div>
                <p style="font-size: 11px; color: #94a3b8; margin: 0; margin-bottom: 4px;">
                    {{ \Carbon\Carbon::parse($b->jam_mulai)->format('d M Y') }} • {{ \Carbon\Carbon::parse($b->jam_mulai)->format('H:i') }}
                </p>
                <h4 style="font-size: 15px; font-weight: 700; color: #1e293b; margin: 0; text-transform: uppercase;">
                    {{ $b->nama_pemesan }}
                </h4>
                <p style="font-size: 12px; color: #64748b; margin: 4px 0 0;">
                    Lapangan: {{ $b->lapangan }} ({{ $b->durasi }} Jam)
                </p>
            </div>

            <div style="text-align: right; display: flex; flex-direction: column; align-items: flex-end; gap: 8px;">
                <span style="font-size: 10px; font-weight: 700; padding: 4px 8px; border-radius: 20px; background-color: {{ $b->foto_lapangan == 'verified' ? '#dcfce7' : '#fef3c7' }}; color: {{ $b->foto_lapangan == 'verified' ? '#15803d' : '#92400e' }}; text-transform: uppercase;">
                    {{ $b->foto_lapangan == 'verified' ? 'SUKSES' : 'PENDING' }}
                </span>
                
                <h3 style="font-size: 16px; font-weight: 700; color: #1e293b; margin: 0;">
                    Rp{{ number_format($b->total_bayar, 0, ',', '.') }}
                </h3>

                @if($b->foto_lapangan == 'verified')
                <a href="{{ route('booking.struk', $b->id) }}" 
                   style="font-size: 10px; font-weight: 700; color: #2563eb; text-decoration: none; border: 1px solid #2563eb; padding: 5px 12px; border-radius: 8px; display: inline-flex; align-items: center; gap: 5px; background-color: white; transition: 0.3s;">
                    <span>📄</span> CETAK STRUK
                </a>
                @else
                <p style="font-size: 9px; color: #94a3b8; margin: 0; font-style: italic;">Menunggu Verifikasi Admin</p>
                @endif
            </div>
            
        </div>
        @empty
        <div style="text-align: center; padding: 40px; color: #94a3b8;">
            <p style="font-size: 50px; margin-bottom: 10px;">🏟️</p>
            <p style="font-size: 14px;">Belum ada riwayat tanding nih. Yuk booking!</p>
        </div>
        @endforelse
    </div>

</div>