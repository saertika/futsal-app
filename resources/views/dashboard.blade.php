<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Ringkasan Admin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-b-4 border-blue-500 p-6">
                    <p class="text-sm text-gray-500 uppercase font-bold">Total Booking</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $total_booking }}</p>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-b-4 border-green-500 p-6">
                    <p class="text-sm text-gray-500 uppercase font-bold">Hari Ini</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $booking_hari_ini }}</p>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-b-4 border-yellow-500 p-6">
                    <p class="text-sm text-gray-500 uppercase font-bold">Sudah Bayar</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $sudah_bayar }}</p>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-b-4 border-purple-500 p-6">
                    <p class="text-sm text-gray-500 uppercase font-bold">Total Omzet</p>
                    <p class="text-2xl font-bold text-gray-800">Rp{{ number_format($total_duit, 0, ',', '.') }}</p>
                </div>

            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Navigasi Cepat</h3>
                <a href="{{ route('booking.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition ease-in-out duration-150">
                    Lihat Semua Data Booking
                </a>
            </div>

        </div>
    </div>
</x-app-layout>