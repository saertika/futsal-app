<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Futsal App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-50 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md border-b-8 border-blue-600">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-extrabold text-blue-800 tracking-tighter uppercase italic">Daftar Tim</h2>
            <p class="text-gray-500 text-sm mt-1 font-semibold">Buat akun untuk mulai booking lapangan</p>
        </div>

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-blue-900 uppercase mb-1">Nama Lengkap / Nama Tim</label>
                    <input type="text" name="name" required 
                        class="w-full px-4 py-3 border border-blue-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-blue-900 uppercase mb-1">Alamat Email</label>
                    <input type="email" name="email" required 
                        class="w-full px-4 py-3 border border-blue-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-blue-900 uppercase mb-1">Password</label>
                    <input type="password" name="password" required 
                        class="w-full px-4 py-3 border border-blue-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-blue-900 uppercase mb-1">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required 
                        class="w-full px-4 py-3 border border-blue-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-sm">
                </div>

                <button type="submit" 
                    class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold uppercase tracking-widest hover:bg-blue-700 transition duration-300 shadow-blue-200 shadow-lg mt-2">
                    Daftar Sekarang
                </button>
            </div>
        </form>

        <div class="mt-6 text-center text-sm text-gray-600">
            Sudah ada akun? <a href="{{ route('login') }}" class="text-blue-600 font-bold hover:underline">Masuk</a>
        </div>
    </div>

</body>
</html>