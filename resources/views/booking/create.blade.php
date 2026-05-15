<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Futsal - Customer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Kita bikin backgroundnya Navy Blue biar matching */
        body { background-color: #0a192f; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-6">

    <div class="w-full max-w-lg bg-white rounded-3xl shadow-2xl overflow-hidden border-t-[10px] border-blue-600">
        <div class="p-8">
            <div class="text-center mb-10">
                <h1 class="text-3xl font-black text-gray-800 uppercase italic tracking-tighter">
                    ⚽ Booking Lapangan
                </h1>
                {{-- Garis Bawah Biru --}}
                <div class="h-1 w-20 bg-blue-600 mx-auto mt-2 rounded-full"></div>
            </div>

            <form action="{{ route('booking.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    
    {{-- NAMA TEAM --}}
    <div>
        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Nama Team</label>
        <input type="text" name="nama_pemesan" required 
            class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-100 rounded-xl focus:border-blue-500 focus:outline-none font-bold uppercase transition"
            placeholder="Contoh: Real Madrid">
    </div>

    <div class="grid grid-cols-2 gap-4">
        {{-- JENIS LAPANGAN --}}
        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Jenis Lapangan</label>
            <select name="pilih_lapangan" required 
                class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-100 rounded-xl focus:border-blue-500 focus:outline-none font-bold text-gray-700">
                <option value="Vinyl">🔵 VINYL</option>
                <option value="Sintetis">⚪ SINTETIS</option>
            </select>
        </div>

        {{-- DURASI --}}
        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Durasi (Jam)</label>
            <select name="durasi" required 
                class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-100 rounded-xl focus:border-blue-500 focus:outline-none font-bold text-gray-700">
                @for($i=1; $i<=4; $i++)
                    <option value="{{ $i }}">{{ $i }} Jam</option>
                @endfor
            </select>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4">
        {{-- TANGGAL --}}
        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Tanggal Main</label>
            <input type="date" name="tanggal_booking" required 
                class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-100 rounded-xl focus:border-blue-500 focus:outline-none font-bold">
        </div>

        {{-- JAM --}}
        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Jam Mulai</label>
            <input type="time" name="waktu_mulai" required 
                class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-100 rounded-xl focus:border-blue-500 focus:outline-none font-bold text-blue-600">
        </div>
    </div>

    {{-- INFO PEMBAYARAN QRIS --}}
    <div class="bg-blue-50 border-2 border-blue-200 rounded-2xl p-6">
        <div class="flex flex-col items-center">
            <h4 class="text-[10px] font-black text-blue-800 uppercase tracking-widest mb-4 italic text-center">⚡ Scan QRIS Untuk Pembayaran</h4>
            
            <div class="bg-white p-3 rounded-xl shadow-md mb-4 border-2 border-blue-100">
                {{-- Pastiin filenya ada di public/img/qris.png --}}
                <img src="{{ asset('img/qris.png') }}" alt="QRIS" class="w-48 h-48 object-contain">
            </div>

            <div class="text-center">
                <p class="text-sm font-black text-blue-900 uppercase">FUTSAL APP PALEMBANG</p>
                <p class="text-[9px] text-blue-500 font-bold uppercase mt-1 italic">Harga: Rp 100.000 / Jam</p>
            </div>
        </div>
    </div>

    {{-- UPLOAD BUKTI TRANSFER --}}
    <div>
        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 font-italic">Upload Bukti Pembayaran</label>
        <div class="relative w-full py-4 px-4 bg-white border-2 border-dashed border-blue-300 rounded-xl text-center hover:border-blue-500 transition cursor-pointer">
            <input type="file" name="foto_lapangan" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
            <span class="text-xs font-bold text-blue-500">📸 Klik di sini untuk upload foto</span>
        </div>
    </div>

    <button type="submit" 
        class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-xl shadow-xl shadow-blue-200 transition duration-300 uppercase tracking-widest italic">
        Konfirmasi Booking ⚽
    </button>
</form>

              

</body>
</html>