<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 shadow-sm sm:rounded-xl border-t-4 border-blue-600">
                <h3 class="text-lg font-extrabold text-gray-700 uppercase italic mb-6">Koreksi Data Booking</h3>

                <form action="{{ route('booking.update', $booking->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-600">Nama Tim / Pemesan</label>
                            <input type="text" name="nama_pemesan" value="{{ $booking->nama_pemesan }}" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-600">Tipe Lapangan</label>
                            <select name="lapangan" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500">
                                <option value="Vinyl" {{ $booking->lapangan == 'Vinyl' ? 'selected' : '' }}>Vinyl</option>
                                <option value="Sintetis" {{ $booking->lapangan == 'Sintetis' ? 'selected' : '' }}>Sintetis</option>
                                <option value="Matras" {{ $booking->lapangan == 'Matras' ? 'selected' : '' }}>Matras</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-600">Total Bayar (Rp)</label>
                            <input type="number" name="total_bayar" value="{{ $booking->total_bayar }}" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500">
                        </div>

                        <div class="flex gap-3 pt-4">
                            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold text-xs uppercase shadow-md hover:bg-blue-700">
                                Simpan Perubahan
                            </button>
                            <a href="{{ route('booking.index') }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg font-bold text-xs uppercase hover:bg-gray-300 text-center">
                                Batal
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>