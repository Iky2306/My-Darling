<x-landing-layout>

    <!-- Navbar -->
    <nav class="sticky top-0 z-50 bg-white shadow-sm">
        <div class="container mx-auto px-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('images/logo_mydarling1.png') }}" alt="Logo Bank Sampah"
                        class="h-14 w-14 object-contain" />
                    <span class="text-secondary text-xl font-bold">My Darling</span>
                </div>
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-gray-600 focus:outline-none">
                        <i data-feather="menu" class="h-6 w-6"></i>
                    </button>
                </div>
                <div class="hidden items-center space-x-10 md:flex">
                    <a href="{{ route('landing') }}" class="text-secondary hover:text-primary font-medium">Beranda</a>
                    <a href="{{ route('landing') }}#tentang" class="text-secondary hover:text-primary font-medium">Tentang Kami</a>
                    <a href="{{ route('grafik-sampah') }}" class="text-secondary hover:text-primary font-medium">Grafik</a>
                    <!-- <a href="{{ route('peta-petugas') }}" class="text-secondary hover:text-primary font-medium">Peta Petugas</a> -->
                    <a href="{{ route('landing') }}#jenis-sampah" class="text-secondary hover:text-primary font-medium">
                        Jenis Sampah
                    </a>
                    <a href="{{ route('tata-cara') }}" class="text-secondary hover:text-primary font-medium">Tata Cara</a>
                    <!-- 🔽 Tombol download manual book -->
                     <a href="{{ asset('pdf/MANUAL BOOK MY DARLING.pdf') }}" download
                    class="flex items-center gap-2 text-secondary hover:text-primary font-medium">
                    <i data-feather="download" class="h-4 w-4"></i>
                    <span>Panduan</span>
                     </a>
                    <!-- <a href="{{ route('login') }}" class="text-secondary hover:text-primary font-medium">Masuk
                        Petugas</a> -->
                    <div class="flex gap-3">
                        <a href="{{ route('register') }}"
                            class="text-primary hover:bg-light-orange rounded-lg px-5 py-2 transition duration-300 hover:text-white">Daftar</a>
                        <a href="{{ route('login') }}"
                            class="bg-primary hover:bg-light0orange rounded-lg px-5 py-2 text-white transition duration-300">Masuk</a>
                    </div>
                </div>
            </div>
            <div id="mobile-menu" class="mt-4 hidden pb-2 md:hidden">
                <a href="{{ route('landing') }}" class="text-secondary hover:text-primary block py-2 font-medium">Beranda</a>
                <a href="{{ route('landing') }}#tentang" class="text-secondary hover:text-primary block py-2 font-medium">Tentang Kami</a>
                <a href="{{ route('grafik-sampah') }}" class="text-secondary hover:text-primary block py-2 font-medium">Grafik</a>
                <!-- <a href="{{ route('peta-petugas') }}" class="text-secondary hover:text-primary block py-2 font-medium">Peta Petugas</a> -->
                <a href="{{ route('landing') }}#jenis-sampah" class="text-secondary hover:text-primary block py-2 font-medium">Jenis
                    Sampah</a>
                <a href="{{ route('tata-cara') }}" class="text-secondary hover:text-primary block py-2 font-medium">Tata Cara</a>
                <!-- 🔽 Tombol download di menu mobile -->
            <a href="{{ asset('pdf/MANUAL BOOK MY DARLING.pdf') }}" download
                class="text-secondary hover:text-primary block py-2 font-medium">
                Panduan
            </a>
                <!-- <a href="masuk-petugas.html" class="text-secondary hover:text-primary block py-2 font-medium">Masuk
                    Petugas</a> -->
                <a href="{{ route('register') }}"
                    class="text-primary hover:bg-light-orange mt-2 block w-fit rounded-lg px-4 py-2 transition duration-300 hover:text-white">Daftar</a>
                <a href="{{ route('login') }}"
                    class="bg-primary hover:bg-light-orange mt-2 block w-fit rounded-lg px-4 py-2 text-white transition duration-300">Masuk</a>
            </div>
        </div>
    </nav>

   <!-- 🔧 Script untuk toggle hamburger -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const menuButton = document.getElementById("mobile-menu-button");
            const mobileMenu = document.getElementById("mobile-menu");

            if (menuButton && mobileMenu) {
                menuButton.addEventListener("click", () => {
                    mobileMenu.classList.toggle("hidden");
                });
            }

            // Jalankan Feather icons setelah DOM siap
            if (typeof feather !== "undefined") {
                feather.replace();
            }

            // Pastikan toggle juga berfungsi setelah feather mengganti ikon
            setTimeout(() => {
                const newMenuButton = document.getElementById("mobile-menu-button");
                if (newMenuButton && mobileMenu && !newMenuButton.dataset.bound) {
                    newMenuButton.addEventListener("click", () => {
                        mobileMenu.classList.toggle("hidden");
                    });
                    newMenuButton.dataset.bound = "true";
                }
            }, 100);
        });
    </script>

<!-- 📊 Statistik & Grafik My Darling -->
<section id="grafik" class="bg-gray-50 py-20">
  <div class="container mx-auto px-4 sm:px-6 lg:px-8">

    <!-- 🏷️ Judul -->
    <div class="text-center mb-12">
      <h2 class="text-secondary text-3xl md:text-4xl font-bold mb-4">
        Grafik Bank Sampah My Darling
      </h2>
      <div class="bg-primary mx-auto mb-6 h-1 w-16 rounded"></div>
      <p class="max-w-2xl mx-auto text-gray-600 leading-relaxed">
        Capaian pengelolaan sampah masyarakat Kadu Agung selama tahun 
        <span class="font-semibold text-primary">{{ $year }}</span>.
      </p>
    </div>

        <!-- 📌 Ringkasan -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-12 mx-auto max-w-3xl justify-items-center">
  <div class="bg-white rounded-xl shadow-md p-6 text-center hover:shadow-lg transition w-full">
    <i data-feather="users" class="h-8 w-8 text-green-500 mx-auto"></i>
    <h3 class="text-3xl font-bold text-gray-800 mt-3">{{ number_format($totalNasabah) }}</h3>
    <p class="text-gray-600 mt-1">Nasabah</p>
  </div>

  <div class="bg-white rounded-xl shadow-md p-6 text-center hover:shadow-lg transition w-full">
    <i data-feather="trash" class="h-8 w-8 text-yellow-500 mx-auto"></i>
    <h3 class="text-3xl font-bold text-gray-800 mt-3">{{ number_format($totalSampah, 0, ',', '.') }} kg</h3>
    <p class="text-gray-600 mt-1">Total Sampah Terkumpul</p>
  </div>
</div>
    
    <!-- 📈 Grafik -->
    <div class="grid md:grid-cols-2 gap-8 mb-16">
      <!-- Grafik Bar Bulanan -->
      <div class="bg-white shadow-md rounded-xl p-6 flex flex-col justify-between h-[420px]">
        <h3 class="text-secondary font-semibold text-center mb-4">Total Sampah per Bulan</h3>
        <div class="flex-1">
          <canvas id="chartBulanan" class="w-full h-[240px] sm:h-[300px] md:h-[360px]"></canvas>
        </div>
      </div>

      <!-- Grafik Doughnut Jenis Sampah -->
      <div class="bg-white shadow-md rounded-xl p-6 flex flex-col justify-between h-[420px]">
        <h3 class="text-secondary font-semibold text-center mb-4">Jenis Sampah Terbanyak</h3>
        <div class="flex-1 flex items-center justify-center">
          <canvas id="chartJenis" class="w-[280px] sm:w-[320px] md:w-[360px] h-[280px]"></canvas>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 🧾 Transaksi Terakhir -->
<section id="transaksi-terakhir" class="bg-white py-20">
  <div class="container mx-auto px-6 lg:px-8">
    <div class="text-center mb-12">
      <h2 class="text-secondary text-3xl md:text-4xl font-bold mb-4">
        Transaksi Terbaru
      </h2>
      <div class="bg-primary mx-auto mb-6 h-1 w-16 rounded"></div>
      <p class="text-gray-600 max-w-2xl mx-auto">
        5 transaksi pengambilan atau setoran terakhir yang tercatat dalam sistem My Darling.
      </p>
    </div>

    <div class="overflow-x-auto bg-gray-50 rounded-xl shadow-lg p-6">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-primary text-white">
            <th class="px-4 py-3 rounded-l-lg">Tanggal</th>
            <th class="px-4 py-3">Nama Nasabah</th>
            <th class="px-4 py-3">Jenis Sampah</th>
            <th class="px-4 py-3 text-right rounded-r-lg">Total (Rp)</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          @forelse($recentDeposits as $deposit)
          <tr class="hover:bg-gray-100 transition">
            <td class="px-4 py-3">{{ $deposit->deposit_date->format('d/m/Y') }}</td>
            <td class="px-4 py-3">{{ $deposit->user->name }}</td>
            <td class="px-4 py-3">{{ $deposit->wasteType->name }}</td>
            <td class="px-4 py-3 text-right">Rp {{ number_format($deposit->total_amount, 0, ',', '.') }}</td>
          </tr>
          @empty
          <tr>
            <td colspan="4" class="text-center text-gray-500 py-4">Belum ada transaksi</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- 🏆 Peringkat Nasabah Terbaik -->
<section id="peringkat" class="bg-gray-50 py-20">
  <div class="container mx-auto px-6 lg:px-8">
    <div class="text-center mb-12">
      <h2 class="text-secondary text-3xl md:text-4xl font-bold mb-4">
        Peringkat Nasabah Terbaik
      </h2>
      <div class="bg-primary mx-auto mb-6 h-1 w-16 rounded"></div>
      <p class="text-gray-600 max-w-2xl mx-auto">
        5 nasabah paling aktif menyetorkan sampah di tahun {{ $year }} 💪
      </p>
    </div>

    <div class="bg-white shadow-md rounded-xl overflow-hidden">
      <table class="w-full text-left border-collapse">
        <thead class="bg-primary text-white">
          <tr>
            <th class="px-4 py-3 rounded-l-lg">Peringkat</th>
            <th class="px-4 py-3">Nama Nasabah</th>
            <th class="px-4 py-3 text-right rounded-r-lg">Total Setoran (Kg)</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          @forelse($topNasabah as $index => $nasabah)
          <tr class="hover:bg-gray-100 transition">
            <td class="px-4 py-3 font-bold text-primary">
              @if($index == 0) 🥇 
              @elseif($index == 1) 🥈 
              @elseif($index == 2) 🥉 
              @else {{ $index + 1 }} 
              @endif
            </td>
            <td class="px-4 py-3 text-gray-700">
              {{ $nasabah->user->name ?? 'Tidak Diketahui' }}
            </td>
            <td class="px-4 py-3 text-right font-semibold text-gray-800">
              {{ number_format($nasabah->total_kg, 2, ',', '.') }} Kg
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="3" class="text-center py-4 text-gray-500">Belum ada data setoran</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- Footer -->
    <footer class="bg-gray-700 py-12 text-white">
        <div class="container mx-auto px-8">
            <div class="flex flex-col justify-between gap-10 md:flex-row">
                <!-- Brand & Description -->
                <div class="md:w-1/3">
                    <div class="mb-6 flex items-center">
                        <img src="{{ asset('images/logo_mydarling1.png') }}" alt="Logo Bank Sampah"
                            class="mr-3 h-20 w-20" />
                        <span class="text-xl font-bold leading-tight"> My Darling</span>
                    </div>
                    <p class="leading-relaxed text-gray-300">
                        Solusi pengelolaan sampah terpadu untuk lingkungan yang lebih bersih dan berkelanjutan.
                    </p>
                </div>

                <!-- Footer Links -->
                <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 md:w-2/3 md:grid-cols-4">
                    <!-- Layanan -->
                    <div>
                        <h3 class="mb-4 text-lg font-bold">Layanan</h3>
                        <ul class="space-y-3 text-gray-300">
                            <li><a href="#" class="hover:text-primary">Pengambilan Sampah</a></li>
                            <li><a href="#" class="hover:text-primary">Penukaran Saldo Tabungan</a></li>
                            <li><a href="#" class="hover:text-primary">Iuran Bulanan</a></li>
                            <li>
                                <a href="#" class="hover:text-primary">Pengambilan Rutin Sampah Rumah Tangga</a>
                            </li>
                        </ul>
                    </div>

                    <!-- Perusahaan -->
                    <div>
                        <h3 class="mb-4 text-lg font-bold">Perusahaan</h3>
                        <ul class="space-y-3 text-gray-300">
                            <li><a href="{{ route('landing') }}#tentang" class="hover:text-primary">Tentang Kami</a></li>
                            <li><a href="{{ route('grafik-sampah') }}" class="hover:text-primary">Grafik</a></li>
                            <!-- <li><a href="{{ route('peta-petugas') }}" class="hover:text-primary">Peta Petugas</a></li> -->
                            <li><a href="{{ route('landing') }}#jenis-sampah" class="hover:text-primary">Jenis Sampah</a></li>
                            <li><a href="{{ route('tata-cara') }}" class="hover:text-primary">Tata Cara</a></li>
                            <li><a href="{{ route('login') }}" class="hover:text-primary">Masuk Petugas</a></li>
                        </ul>
                    </div>

                    <!-- Tautan Resmi -->
                    <div>
                        <h3 class="mb-4 text-lg font-bold">Tautan Resmi</h3>
                        <ul class="space-y-3 text-gray-300">
                            <li><a href="https://laporpak.kaduagung.my.id" target="_blank" class="hover:text-primary">Pengaduan Masyarakat</a></li>
                            <li><a href="https://kaduagung.tangerangkab.go.id/" target="_blank" class="hover:text-primary">Informasi Kelurahan Kadu Agung</a></li>
                        </ul>
                    </div>

                    <!-- Kontak -->
                    <div>
                        <h3 class="mb-4 text-lg font-bold">Kontak</h3>
                        <ul class="space-y-3 text-gray-300">
                            <li class="flex items-start">
                                <i data-feather="map-pin" class="text-primary mr-3 mt-1 h-5 w-5 shrink-0"></i>
                                <span>
                                    Jl Kh. Mahbubih No 04 Kaduagung - Tigaraksa<br />
                                    Kabupaten Tangerang, Banten 15720
                                </span>
                            </li>
                            <li class="flex items-start">
                                <i data-feather="phone" class="text-primary mr-3 mt-1 h-5 w-5"></i>
                                <span>(021) 29417722</span>
                            </li>
                            <li class="flex items-start">
                                <i data-feather="mail" class="text-primary mr-3 mt-1 h-5 w-5"></i>
                                <span>info@kaduagung.com</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Copyright -->
            <div class="mt-10 border-t border-gray-600 pt-6 text-center text-sm text-gray-400">
                &copy; 2025 My Darling. Hak Cipta Dilindungi.
                <div class="mt-2 space-x-4">
                    <a href="{{ route('privacy') }}" class="hover:text-primary underline">Kebijakan Privasi</a>
                    <span>|</span>
                    <a href="{{ route('terms') }}" class="hover:text-primary underline">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

<!-- 📊 Script Grafik -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
  if (typeof feather !== 'undefined') feather.replace();

  const labels = {!! json_encode($labels) !!};
  const values = {!! json_encode($values) !!};
  const jenisLabels = {!! json_encode($jenisLabels) !!};
  const jenisValues = {!! json_encode($jenisValues) !!};

  // 🎨 Warna seragam agar grafik lebih stabil
  const baseColor = "#16a34a";

  // ================================
  // 📊 GRAFIK BAR (STABIL, TIDAK NAIK-TURUN)
  // ================================
  const ctx1 = document.getElementById('chartBulanan').getContext('2d');
  new Chart(ctx1, {
    type: 'bar',
    data: {
      labels: labels,
      datasets: [{
        label: 'Total Sampah (Kg)',
        data: values,
        backgroundColor: baseColor + "55",  // lebih soft & stabil
        borderColor: baseColor,
        borderWidth: 1.5,
        borderRadius: 4,
        maxBarThickness: 45, // 🟢 batas maksimal ukuran batang
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: ctx => `${ctx.raw} kg`
          }
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          grace: "10%",    // 🟢 memberi ruang agar tidak mepet
          ticks: {
            color: "#4b5563",
            font: { size: 12 }
          },
          grid: { color: "#e5e7eb" }
        },
        x: {
          grid: { display: false },
          ticks: {
            color: "#4b5563",
            font: { size: 12 },
            autoSkip: false,
            maxRotation: 0,
            minRotation: 0,
          }
        }
      }
    }
  });

  // ================================
  // 🍩 GRAFIK DONAT (RAPIH & BERSIH)
  // ================================
  const ctx2 = document.getElementById('chartJenis').getContext('2d');
  new Chart(ctx2, {
    type: 'doughnut',
    data: {
      labels: jenisLabels,
      datasets: [{
        data: jenisValues,
        backgroundColor: [
          "#16a34a", "#0284c7", "#f59e0b",
          "#8b5cf6", "#ef4444", "#14b8a6",
          "#f97316", "#0ea5e9"
        ],
        hoverOffset: 8
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: "bottom",
          labels: {
            color: "#4b5563",
            font: { size: 12 },
            padding: 16,
          }
        }
      }
    }
  });

});
</script>
</x-landing-layout>