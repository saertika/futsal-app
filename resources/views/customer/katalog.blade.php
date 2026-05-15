<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog Lapangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow-sm border-b-2 border-blue-500 p-4 mb-8">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-4">
            <a href="/dashboard" class="text-blue-600 font-bold"><i class="fas fa-arrow-left"></i> Kembali</a>
            <h1 class="text-xl font-bold text-gray-800">Pilih Lapangan</h1>
            <div></div> </div>
    </nav>

    <div class="max-w-6xl mx-auto px-4 pb-12">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <div class="bg-white rounded-2xl shadow-md overflow-hidden border-b-4 border-blue-500">
                <img src="https://images.unsplash.com/photo-1574629810360-7efbbe195018?q=80&w=1000" class="w-full h-64 object-cover" alt="Vinyl">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-2">
                        <h3 class="text-2xl font-bold text-gray-800">Lapangan Vinyl</h3>
                        <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-1 rounded">Indoor</span>
                    </div>
                    <p class="text-gray-600 text-sm mb-4">Lantai vinyl berkualitas tinggi, empuk, dan tidak licin. Standar turnamen internasional.</p>
                    <ul class="text-sm text-gray-500 mb-6 space-y-1">
                        <li><i class="fas fa-check text-green-500 mr-2"></i> Penerangan LED Terang</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i> Bench Pemain Luas</li>
                    </ul>
                    <div class="flex justify-between items-center border-t pt-4">
                        <span class="text-xl font-bold text-blue-600">Rp 100.000 <span class="text-sm text-gray-400 font-normal">/jam</span></span>
                        <a href="/booking" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-blue-700 transition">Booking</a>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-md overflow-hidden border-b-4 border-green-500">
                <img src="https://images.unsplash.com/photo-1529900748604-07564a03e7a6?q=80&w=1000" class="w-full h-64 object-cover" alt="Sintetis">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-2">
                        <h3 class="text-2xl font-bold text-gray-800">Lapangan Sintetis</h3>
                        <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded">Outdoor</span>
                    </div>
                    <p class="text-gray-600 text-sm mb-4">Rumput sintetis premium yang lembut, meminimalisir cedera lecet saat jatuh.</p>
                    <ul class="text-sm text-gray-500 mb-6 space-y-1">
                        <li><i class="fas fa-check text-green-500 mr-2"></i> Sirkulasi Udara Alami</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i> Harga Lebih Ekonomis</li>
                    </ul>
                    <div class="flex justify-between items-center border-t pt-4">
                        <span class="text-xl font-bold text-green-600">Rp 100.000 <span class="text-sm text-gray-400 font-normal">/jam</span></span>
                        <a href="/booking" class="bg-green-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-green-700 transition">Booking</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</body>
</html>