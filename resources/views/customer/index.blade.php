<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Pelanggan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<body>
    <div class="min-h-screen bg-gray-100">
    <nav class="bg-white shadow-sm border-b-2 border-blue-500 p-4 mb-8">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-4">
            <h1 class="text-xl font-bold text-blue-600">FUTSAL-APP <span class="text-gray-400">| Pelanggan</span></h1>
            <div class="flex items-center gap-4">
                <span class="text-sm font-medium text-gray-700">Halo, {{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Log Out</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="max-w-5xl mx-auto px-4">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-extrabold text-gray-800">Layanan Booking Futsal</h2>
            <p class="text-gray-500">Silakan pilih menu di bawah ini untuk memulai</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <a href="/katalog" class="group bg-white p-8 rounded-xl shadow-sm border-b-4 border-blue-500 hover:shadow-md transition-all text-center">
                <div class="text-blue-500 mb-4 group-hover:scale-110 transition-transform">
                    <i class="fas fa-calendar-plus fa-4x"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800">Booking Lapangan</h3>
                <p class="text-gray-500 mt-2">Pilih jadwal dan lapangan favoritmu sekarang.</p>
            </a>

            <a href="/history" class="group bg-white p-8 rounded-xl shadow-sm border-b-4 border-green-500 hover:shadow-md transition-all text-center">
                <div class="text-green-500 mb-4 group-hover:scale-110 transition-transform">
                    <i class="fas fa-history fa-4x"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800">Riwayat Saya</h3>
                <p class="text-gray-500 mt-2">Cek status pembayaran.</p>
            </a>
        </div>
    </div>
</div>

    
</body>
</html>
