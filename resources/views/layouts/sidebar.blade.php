<div class="w-64 bg-gray-900 min-h-screen shadow-lg hidden md:block">
    <div class="p-6">
        <h1 class="text-white text-xl font-bold italic">FUTSAL-APP</h1>
    </div>
    
    <nav class="mt-4 px-4 space-y-2">
        <a href="{{ route('dashboard') }}" class="flex items-center text-gray-300 hover:bg-gray-800 hover:text-white p-3 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-gray-800 text-white' : '' }}">
            <span class="mr-3">🏠</span> Dashboard
        </a>
        
        <a href="{{ route('booking.index') }}" class="flex items-center text-gray-300 hover:bg-gray-800 hover:text-white p-3 rounded-lg transition {{ request()->routeIs('booking.index') ? 'bg-gray-800 text-white' : '' }}">
            <span class="mr-3">⚽</span> Booking Futsal
        </a>
        
        <div class="pt-4 border-t border-gray-700">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left text-gray-400 hover:text-red-400 p-3">
                    🚪 Log Out
                </button>
            </form>
        </div>
    </nav>
</div>