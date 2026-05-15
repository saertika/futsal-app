<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase italic">
            {{ __('Manajemen Booking Futsal') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 shadow-sm sm:rounded-xl border-t-4 border-blue-600">
                
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-extrabold text-gray-700 uppercase italic">Data Transaksi & Validasi</h3>
                    
                    <div class="flex gap-3">
                        <a href="{{ route('booking.pdf') }}" class="bg-red-600 hover:bg-red-800 text-white px-4 py-2 rounded-lg text-xs font-bold shadow-sm transition flex items-center">
                            PDF
                        </a>
                        <a href="{{ route('booking.export') }}" 
                           style="background-color: #dcfce7; color: #15803d; border: 1px solid #86efac; padding: 8px 16px; border-radius: 8px; font-size: 12px; font-weight: bold; text-decoration: none; display: flex; align-items: center;">
                            <i class="fa-solid fa-file-excel" style="margin-right: 8px;"></i> EXCEL
                        </a>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-lg border border-gray-200">
                    <table class="w-full text-sm text-center border-collapse">
                        <thead class="bg-gray-100 font-bold uppercase text-gray-600">
                            <tr>
                                <th class="px-4 py-4 border">Nama Team</th>
                                <th class="px-4 py-4 border">Tipe Lapangan</th>
                                <th class="px-4 py-4 border">Jadwal & Jam</th>
                                <th class="px-4 py-4 border">Total Bayar</th>
                                <th class="px-4 py-4 border">Bukti Bayar</th> 
                                <th class="px-4 py-4 border">Status</th>
                                <th class="px-4 py-4 border">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($bookings as $b)
                            <tr class="hover:bg-gray-50 transition text-center text-xs">
                                <td class="px-4 py-4 border font-bold text-gray-800 uppercase">{{ $b->nama_pemesan }}</td>
                                <td class="px-4 py-4 border font-bold text-blue-600 italic">{{ $b->lapangan }}</td>
                                <td class="px-4 py-4 border">
                                    {{ \Carbon\Carbon::parse($b->jam_mulai)->format('d/m/Y | H:i') }}
                                </td>
                                <td class="px-4 py-4 border font-black text-green-700">
                                    Rp {{ number_format($b->total_bayar, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-4 border">
                                    @if($b->foto_lapangan)
                                        <a href="{{ asset('futsal/'.$b->foto_lapangan) }}" target="_blank" 
                                           class="bg-blue-600 text-white px-3 py-1 rounded-md font-black text-[10px]">
                                           👁️ LIHAT
                                        </a>
                                    @else
                                        <span class="text-gray-400 italic">Belum Upload</span>
                                    @endif
                                </td>
                               <td class="px-4 py-4 border text-center">
    @if($b->foto_lapangan === 'verified')
        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-[10px] font-bold border border-blue-200">
            LUNAS
        </span>
    @else
        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-[10px] font-bold border border-red-200">
            PENDING
        </span>
    @endif
</td>
 <td class="px-4 py-4 border">
    <div class="flex items-center justify-center gap-3">
        {{-- Tombol TERIMA --}}
        @if($b->foto_lapangan !== 'verified')
            <form action="{{ route('booking.konfirmasi', $b->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" 
    class="bg-indigo-900 hover:bg-indigo-800 text-black text-[10px] font-bold uppercase px-3 py-1.5 rounded shadow-sm transition-all active:scale-95 border border-indigo-700">
    Terima
</button>
            </form>
        @endif

        {{-- Tombol EDIT --}}
        <a href="{{ route('booking.edit', $b->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white text-[10px] font-bold uppercase px-3 py-1.5 rounded shadow-sm transition-all active:scale-95">
            Edit
        </a>

        {{-- Tombol HAPUS --}}
        <form action="{{ route('booking.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Yakin hapus Sar?')">
            @csrf 
            @method('DELETE')
            <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white text-[10px] font-bold uppercase px-3 py-1.5 rounded shadow-sm transition-all active:scale-95">
                Hapus
            </button>
        </form>
    </div>
</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="py-10 text-gray-400 italic font-bold">BELUM ADA DATA YANG MASUK, SAR!</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                {{-- REKAP TOTAL --}}
                <div class="mt-6 p-4 bg-gray-50 rounded-lg border border-dashed border-gray-300 flex justify-between items-center">
                    <span class="text-gray-600 font-bold uppercase text-xs">Total Pendapatan:</span>
                    <span class="text-xl font-extrabold text-green-600">Rp {{ number_format($bookings->sum('total_bayar'), 0, ',', '.') }}</span>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>