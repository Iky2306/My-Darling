<x-app-layout>
    <div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto">

        @php
            $user = Auth::user();
        @endphp

        {{-- ✅ WARNING UNTUK PETUGAS NONAKTIF --}}
        @if($user->status === 'inactive')
            <div class="bg-amber-100 border-l-4 border-amber-500 p-4 rounded-lg mb-8">
                <div class="flex items-center">
                    <i data-feather="alert-triangle" class="h-5 w-5 text-amber-600 mr-2"></i>
                    <p class="text-amber-700 font-medium">
                        Akun Anda saat ini dinonaktifkan. Silakan hubungi admin untuk mengaktifkan kembali.
                    </p>
                </div>
            </div>
        @endif

        <div class="sm:flex sm:justify-between sm:items-center mb-8">
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl md:text-3xl text-gray-800 dark:text-gray-100 font-bold">
                    Dashboard Petugas
                </h1>
            </div>
        </div>

        {{-- ✅ HANYA TAMPIL JIKA PETUGAS AKTIF --}}
        @if($user->status === 'active')

            {{-- ==== KARTU RINGKASAN ==== --}}
            <div class="grid grid-cols-12 gap-6 mb-10">
                <div class="col-span-12 sm:col-span-4 xl:col-span-3">
                    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-lg p-5">
                        <div class="flex items-center">
                            <div class="ml-5 mr-auto">
                                <h2 class="text-gray-600 dark:text-gray-200 text-sm font-medium">Total Sampah</h2>
                                <p class="text-lg text-gray-800 dark:text-gray-100 font-semibold">
                                    {{ number_format($totalSampah) }} kg
                                </p>
                            </div>
                            <div class="flex items-center justify-center w-10 h-10 bg-yellow-500 rounded-2xl">
                                <i data-feather="trash" class="text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-span-12 sm:col-span-4 xl:col-span-3">
                    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-lg p-5">
                        <div class="flex items-center">
                            <div class="ml-5 mr-auto">
                                <h2 class="text-gray-600 dark:text-gray-200 text-sm font-medium">Total Transaksi Setoran</h2>
                                <p class="text-lg text-gray-800 dark:text-gray-100 font-semibold">
                                    {{ number_format($totalSetoran) }}
                                </p>
                            </div>
                            <div class="flex items-center justify-center w-10 h-10 bg-red-500 rounded-2xl">
                                <i data-feather="arrow-up" class="text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-span-12 sm:col-span-4 xl:col-span-3">
                    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-lg p-5">
                        <div class="flex items-center">
                            <div class="ml-5 mr-auto">
                                <h2 class="text-gray-600 dark:text-gray-200 text-sm font-medium">Total Iuran Bulanan</h2>
                                <p class="text-lg text-gray-800 dark:text-gray-100 font-semibold">
                                    Rp. {{ number_format($totalIuran, 0, ',', '.') }}
                                </p>
                            </div>
                            <div class="flex items-center justify-center w-10 h-10 bg-orange-500 rounded-2xl">
                                <i data-feather="calendar" class="text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ==== GRAFIK PENUKARAN SAMPAH ==== --}}
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-lg p-6 flex justify-center">
                <div class="w-full max-w-4xl">
                    <h2 class="text-gray-800 dark:text-gray-100 text-lg font-semibold mb-3 text-center">
                        Grafik Penukaran Sampah Tahun {{ date('Y') }}
                    </h2>
                    <p class="text-gray-500 dark:text-gray-400 mb-4 text-sm text-center">
                        Menampilkan total berat sampah (Kg) yang ditukarkan nasabah ke petugas setiap bulan.
                    </p>

                    <div class="relative h-[300px]">
                        <canvas id="grafikSampahPetugas"></canvas>
                    </div>
                </div>
            </div>

        @endif {{-- END IF ACTIVE --}}
    </div>

    {{-- ✅ SCRIPT GRAFIK HANYA TAMPIL JIKA AKTIF --}}
    @if($user->status === 'active')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
        document.addEventListener("DOMContentLoaded", async () => {
            const ctx = document.getElementById("grafikSampahPetugas").getContext("2d");
            const response = await fetch(`{{ url('/petugas/grafik-sampah/data') }}`);
            const data = await response.json();

            const bulanSingkat = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];
            const warnaBulan = [
                "#16a34a", "#0284c7", "#f59e0b", "#8b5cf6",
                "#ef4444", "#14b8a6", "#f97316", "#0ea5e9",
                "#84cc16", "#eab308", "#a855f7", "#dc2626"
            ];
            const warnaBackground = warnaBulan.map(c => c + "B3");

            new Chart(ctx, {
                type: "bar",
                data: {
                    labels: bulanSingkat,
                    datasets: [{
                        label: "Total Sampah (Kg)",
                        data: data.values,
                        backgroundColor: warnaBackground,
                        borderColor: warnaBulan,
                        borderWidth: 2,
                        borderRadius: 6,
                        barThickness: 30
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: { label: ctx => `${ctx.raw} kg` }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: {
                                color: '#6b7280',
                                font: { size: 12 },
                                maxRotation: 0,
                                autoSkip: false,
                                padding: 6
                            },
                            offset: true
                        },
                        y: {
                            beginAtZero: true,
                            ticks: { color: "#6b7280", font: { size: 12 } },
                            title: {
                                display: true,
                                text: "Berat (Kg)",
                                color: "#6b7280",
                                font: { size: 13, weight: "600" }
                            }
                        }
                    }
                }
            });
        });
        </script>
    @endif

</x-app-layout>
