<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Futsal App - UNSRI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">
    <div class="flex">
        @include('layouts.sidebar')

        <div class="flex-1 ml-64">
            <div class="bg-white shadow-sm p-4 flex justify-end items-center px-8">
                <span class="text-sm font-medium text-gray-600">{{ Auth::user()->name }}</span>
            </div>

            <main class="p-8">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>