<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Futsal App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-50 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md border-b-8 border-blue-600">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-extrabold text-blue-800 tracking-tighter uppercase italic">Futsal Booking</h2>
            <p class="text-gray-500 text-sm mt-1 font-semibold">Selamat Datang Kembali, Captain!</p>
        </div>

        {{-- Notifikasi Error --}}
        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-3 mb-5 rounded shadow-sm" role="alert">
                <p class="text-xs font-bold uppercase mb-1">Gagal Masuk:</p>
                <ul class="text-xs">
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Notifikasi Sukses Registrasi --}}
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-3 mb-5 rounded shadow-sm">
                <p class="text-xs font-bold uppercase mb-1">Berhasil!</p>
                <p class="text-xs">{{ session('success') }}</p>
            </div>
        @endif

        {{-- Form Login dengan AutoComplete Mati --}}
        <form action="{{ route('login') }}" method="POST" autocomplete="off">
            @csrf
            <div class="space-y-5">
                <div>
                    <label class="block text-xs font-bold text-blue-900 uppercase mb-1">Email Tim</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full px-4 py-3 border border-blue-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-sm" 
                        placeholder="email@futsal.com">
                </div>

                <div>
                    <label class="block text-xs font-bold text-blue-900 uppercase mb-1">Password</label>
                    <input type="password" name="password" required autocomplete="new-password"
                        class="w-full px-4 py-3 border border-blue-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-sm" 
                        placeholder="••••••••">
                </div>

                <button type="submit" 
                    class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold uppercase tracking-widest hover:bg-blue-700 transition duration-300 shadow-blue-200 shadow-lg">
                    Login Sekarang
                </button>
            </div>
        </form>

        <div class="mt-6 text-center text-sm text-gray-600">
            Tim baru? <a href="{{ route('register') }}" class="text-blue-600 font-bold hover:underline">Daftar di sini</a>
        </div>
    </div>

</body>
</html>