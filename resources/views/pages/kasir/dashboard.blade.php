<x-app-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold">Dashboard Kasir</h1>

        <p class="mt-4 text-gray-700">
            Selamat datang, {{ $user->name }}
        </p>

        <div class="mt-6 bg-white p-4 rounded-lg shadow">
            <h2 class="text-lg font-semibold">Total Penarikan yang Diproses</h2>
            <p class="text-3xl font-bold mt-2">{{ $totalProcessed }}</p>
        </div>
    </div>
</x-app-layout>
