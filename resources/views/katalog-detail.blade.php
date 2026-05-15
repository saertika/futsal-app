<x-app-layout>
    <div class="-ml-6 -mt-12 flex flex-col items-start bg-white min-h-screen">
        
        <div class="relative w-[400px] h-[250px] shadow-lg overflow-hidden">
            <img src="{{ asset('img/' . ($jenis == 'vinyl' ? 'vinyl.jpg' : 'rumput.jpg')) }}" 
                 class="w-full h-full object-cover">
            
            <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                <h1 class="text-white font-black uppercase tracking-widest text-xl">
                    {{ $jenis == 'vinyl' ? 'LAPANGAN VINYL' : 'LAPANGAN RUMPUT' }}
                </h1>
            </div>

            <a href="{{ route('dashboard') }}" class="absolute top-4 left-4 bg-white/20 backdrop-blur-md p-2 rounded-full hover:bg-white transition-all group">
                <svg class="w-5 h-5 text-white group-hover:text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
        </div>

        <div class="w-[400px] p-6">
            <h2 class="text-lg font-bold text-slate-800 mb-3 uppercase tracking-tighter">Fasilitas Lengkap</h2>
            <p class="text-slate-600 text-sm leading-relaxed mb-6">
                @if($jenis == 'vinyl')
                    Lantai karet standar kompetisi, anti-slip dan memiliki daya redam benturan yang sangat baik.
                @else
                    Rumput sintetis monofilament terbaru, memberikan sensasi bermain di atas rumput alami yang nyaman.
                @endif
            </p>

            <div class="space-y-3">
                <div class="flex justify-between items-center p-3 bg-slate-50 rounded-lg border border-slate-100">
                    <span class="text-[10px] font-bold text-slate-400">UKURAN</span>
                    <span class="text-xs font-bold text-slate-700">25m x 15m</span>
                </div>
                <div class="flex justify-between items-center p-3 bg-slate-50 rounded-lg border border-slate-100">
                    <span class="text-[10px] font-bold text-slate-400">HARGA</span>
                    <span class="text-xs font-bold text-slate-700">Rp 100.000 / Jam</span>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>