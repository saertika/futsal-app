<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Booking Futsal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 pb-10">
    <nav class="bg-white shadow-sm border-b-2 border-blue-500 p-4 mb-8">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-4">
            <a href="/katalog" class="text-blue-600 font-bold"><i class="fas fa-arrow-left"></i> Kembali ke Katalog</a>
            <h1 class="text-xl font-bold text-gray-800">Form Pemesanan</h1>
            <span></span>
        </div>
    </nav>

    <div class="max-w-2xl mx-auto px-4">
        @if(session('error'))
            <div class="bg-red-500 text-white p-4 rounded-lg mb-4 shadow-md font-bold italic">
                <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border-t-8 border-blue-600">
            <div class="p-8">
                <form action="{{ route('booking.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Lapangan yang Dipilih</label>
                            <select name="pilih_lapangan" class="w-full p-3 border-2 border-gray-100 rounded-lg focus:border-blue-500 outline-none bg-gray-50">
                                <option value="Lapangan Vinyl" {{ request('lapangan') == 'vinyl' ? 'selected' : '' }}>Lapangan Vinyl</option>
                                <option value="Lapangan Sintetis" {{ request('lapangan') == 'sintetis' ? 'selected' : '' }}>Lapangan Sintetis</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Jam Main</label>
                            <input type="datetime-local" name="waktu_mulai" required class="w-full p-3 border-2 border-gray-100 rounded-lg focus:border-blue-500 outline-none">
                            <p class="text-xs text-gray-400 mt-1 italic">*Pastikan pilih jam yang belum dibooking orang lain</p>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Durasi (Jam)</label>
                            <input type="number" name="durasi" id="durasi" placeholder="Misal: 2" required class="w-full p-3 border-2 border-gray-100 rounded-lg focus:border-blue-500 outline-none">
                            <p class="text-blue-600 font-bold mt-2">Total Bayar: Rp <span id="tampil_total">0</span></p>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Upload Bukti Pembayaran / Foto Identitas</label>
                            <input type="file" name="foto_lapangan" required class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>

                        <button type="submit" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-blue-700 hover:shadow-xl transition-all uppercase tracking-wider">
                            Konfirmasi Booking Sekarang ⚽
                        </button>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-4">
    <a href="{{ route('customer.katalog') }}" 
       class="w-full sm:w-1/3 bg-gray-200 text-gray-700 font-bold py-4 rounded-xl text-center hover:bg-gray-300 transition-all uppercase tracking-wider">
       Batal
    </a>


</div>
                </form>
            </div>
        </div>
    </div>
    <div class="flex flex-col sm:flex-row gap-4">
    <a href="{{ route('customer.katalog') }}" 
       class="w-full sm:w-1/3 bg-gray-200 text-gray-700 font-bold py-4 rounded-xl text-center hover:bg-gray-300 transition-all uppercase tracking-wider">
       Batal
    </a>


</div>

    <script>
        const inputDurasi = document.getElementById('durasi');
        const tampilTotal = document.getElementById('tampil_total');
        
        inputDurasi.addEventListener('input', function() {
            const harga = 100000;
            const total = this.value * harga;
            tampilTotal.innerText = total.toLocaleString('id-ID');
        });
    </script>
</body>
</html>