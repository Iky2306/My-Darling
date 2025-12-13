<x-landing-layout>
        <!-- 🌿 Navbar -->
    <nav class="sticky top-0 z-50 bg-white shadow-sm">
        <div class="container mx-auto px-8">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('images/logo_mydarling1.png') }}" 
                         alt="Logo Bank Sampah"
                         class="h-14 w-14 object-contain" />
                    <span class="text-secondary text-xl font-bold">My Darling</span>
                </div>

                <!-- Tombol Hamburger -->
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-gray-600 focus:outline-none">
                        <i data-feather="menu" class="h-6 w-6"></i>
                    </button>
                </div>

                <!-- Menu Desktop -->
                <div class="hidden items-center space-x-10 md:flex">
                    <a href="{{ route('landing') }}" class="text-secondary hover:text-primary font-medium">Beranda</a>
                    <a href="{{ route('landing') }}#tentang" class="text-secondary hover:text-primary font-medium">Tentang Kami</a>
                    <a href="{{ route('grafik-sampah') }}" class="text-secondary hover:text-primary font-medium">Grafik</a>
                    <a href="{{ route('peta-petugas') }}" class="text-secondary hover:text-primary font-medium">Peta Petugas</a>
                    <a href="{{ route('landing') }}#jenis-sampah" class="text-secondary hover:text-primary font-medium">Jenis Sampah</a>
                    <a href="{{ route('tata-cara') }}" class="text-secondary hover:text-primary font-medium">Tata Cara</a>

                    <!-- 🔽 Tombol Download Manual Book -->
                    <a href="{{ asset('pdf/MANUAL BOOK MY DARLING.pdf') }}" 
                       download
                       class="flex items-center gap-2 text-secondary hover:text-primary font-medium">
                        <i data-feather="download" class="h-4 w-4"></i>
                        <span>Panduan</span>
                    </a>

                    <!-- 🔐 Tombol Auth -->
                    <div class="flex gap-3">
                        <a href="{{ route('register') }}"
                           class="text-primary hover:bg-light-orange rounded-lg px-5 py-2 transition duration-300 hover:text-white">
                            Daftar
                        </a>
                        <a href="{{ route('login') }}"
                           class="bg-primary hover:bg-light-orange rounded-lg px-5 py-2 text-white transition duration-300">
                            Masuk
                        </a>
                    </div>
                </div>
            </div>

            <!-- Menu Mobile -->
            <div id="mobile-menu" class="mt-4 hidden pb-2 md:hidden">
                <a href="{{ route('landing') }}" class="text-secondary hover:text-primary block py-2 font-medium">Beranda</a>
                <a href="{{ route('landing') }}#tentang" class="text-secondary hover:text-primary block py-2 font-medium">Tentang Kami</a>
                <a href="{{ route('grafik-sampah') }}" class="text-secondary hover:text-primary block py-2 font-medium">Grafik</a>
                <a href="{{ route('peta-petugas') }}" class="text-secondary hover:text-primary block py-2 font-medium">Peta Petugas</a>
                <a href="{{ route('landing') }}#jenis-sampah" class="text-secondary hover:text-primary block py-2 font-medium">Jenis Sampah</a>
                <a href="{{ route('tata-cara') }}" class="text-secondary hover:text-primary block py-2 font-medium">Tata Cara</a>

                <a href="{{ asset('pdf/MANUAL BOOK MY DARLING.pdf') }}" 
                   download
                   class="text-secondary hover:text-primary block py-2 font-medium">
                    Panduan
                </a>

                <a href="{{ route('register') }}"
                   class="text-primary hover:bg-light-orange mt-2 block w-fit rounded-lg px-4 py-2 transition duration-300 hover:text-white">
                    Daftar
                </a>
                <a href="{{ route('login') }}"
                   class="bg-primary hover:bg-light-orange mt-2 block w-fit rounded-lg px-4 py-2 text-white transition duration-300">
                    Masuk
                </a>
            </div>
        </div>
    </nav>

    <!-- 🔧 Script untuk toggle hamburger -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const menuButton = document.getElementById("mobile-menu-button");
            const mobileMenu = document.getElementById("mobile-menu");

            // Toggle menu mobile
            if (menuButton && mobileMenu) {
                menuButton.addEventListener("click", () => {
                    mobileMenu.classList.toggle("hidden");
                });
            }

            // Jalankan Feather icons setelah DOM siap
            if (typeof feather !== "undefined") {
                feather.replace();
            }

            // Rebind jika icon menu berubah setelah feather.replace()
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

    <!-- Header -->
    <header class="bg-primary py-16">
        <div class="container mx-auto px-8 text-center">
            <h1 class="mb-4 text-4xl font-bold text-white md:text-5xl">Peta Lokasi Petugas My Darling</h1>
            <p class="mx-auto max-w-2xl text-lg text-white opacity-90">
                Lihat titik lokasi petugas aktif Bank Sampah My Darling. Anda bisa datang langsung ke lokasi terdekat untuk melakukan penukaran sampah.
            </p>
        </div>
    </header>

    <!-- Grid Card -->
<section class="pt-16 pb-24 bg-gray-50">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 mt-10 md:grid-cols-2 gap-10">

<!-- CARD 1 -->
<div class="bg-white shadow-lg rounded-xl overflow-hidden opacity-0 translate-y-8 transition-all duration-700 fade-in">
  <div class="p-6 md:p-8">
    <h3 class="text-lg font-bold text-secondary mb-2">
      Petugas 1 — <span class="text-primary">Muhamad Rizki Daelami</span>
    </h3>
    <p class="text-gray-600 text-sm mb-1">📍 Area: Kelurahan Kadu Agung</p>
    <p class="text-green-600 font-medium text-sm mb-2">Status: Aktif</p>

    <p class="text-gray-700 text-sm mb-4">
      <a href="https://wa.me/6281234567890"
         target="_blank"
         class="text-green-600 font-semibold hover:underline flex items-center gap-1">
        <i data-feather="message-circle" class="w-4 h-4 text-green-600"></i>
        Chat Petugas
      </a>
    </p>

    <div class="aspect-video w-full rounded-lg overflow-hidden border border-gray-200">
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15863.93905765934!2d106.47899024031881!3d-6.265733519913012!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e420701b840a31d%3A0xab613f88ad55c4b3!2sKadu%20Agung%2C%20Kec.%20Tigaraksa%2C%20Kabupaten%20Tangerang%2C%20Banten!5e0!3m2!1sid!2sid!4v1762867984282!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>

    <!-- 🔹 Tombol buka lokasi langsung -->
    <div class="mt-4 text-center">
      <a href="https://www.google.com/maps?q=-6.189292360676372,106.55481287498189"
         target="_blank"
         class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-primary text-white rounded-lg hover:bg-light-orange transition duration-300">
        <i data-feather="map-pin" class="w-4 h-4"></i>
        Buka Lokasi
      </a>
    </div>
  </div>
</div>

<!-- CARD 2 -->
<div class="bg-white shadow-lg rounded-xl overflow-hidden opacity-0 translate-y-8 transition-all duration-700 fade-in delay-200">
  <div class="p-6 md:p-8">
    <h3 class="text-lg font-bold text-secondary mb-2">
      Petugas 2 — <span class="text-primary">Putriana Dyah Anjani</span>
    </h3>
    <p class="text-gray-600 text-sm mb-1">📍 Area: Kp. Babakan</p>
    <p class="text-green-600 font-medium text-sm mb-2">Status: Aktif</p>

    <p class="text-gray-700 text-sm mb-4">
      <a href="https://wa.me/6289876543210"
         target="_blank"
         class="text-green-600 font-semibold hover:underline flex items-center gap-1">
        <i data-feather="message-circle" class="w-4 h-4 text-green-600"></i>
        Chat Petugas
      </a>
    </p>

    <div class="aspect-video w-full rounded-lg overflow-hidden border border-gray-200">
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15863.93905765934!2d106.47899024031881!3d-6.265733519913012!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e420701b840a31d%3A0xab613f88ad55c4b3!2sKadu%20Agung%2C%20Kec.%20Tigaraksa%2C%20Kabupaten%20Tangerang%2C%20Banten!5e0!3m2!1sid!2sid!4v1762867984282!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>

    <!-- 🔹 Tombol buka lokasi langsung -->
    <div class="mt-4 text-center">
      <a href="https://www.google.com/maps?q=-6.17699936065403,106.5548454749819"
         target="_blank"
         class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-primary text-white rounded-lg hover:bg-light-orange transition duration-300">
        <i data-feather="map-pin" class="w-4 h-4"></i>
        Buka Lokasi
      </a>
    </div>
  </div>
</div>

        </div>
    </div>
</section>

    <!-- Footer -->
    <footer class="bg-gray-700 mt-10 py-12 text-white">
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
                            <li><a href="{{ route('peta-petugas') }}" class="hover:text-primary">Peta Petugas</a></li>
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

    <!-- Animasi Scroll -->
    <script>
        document.addEventListener('scroll', () => {
            const elements = document.querySelectorAll('.fade-in');
            elements.forEach((el) => {
                const rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight - 100) {
                    el.classList.add('opacity-100', 'translate-y-0');
                }
            });
        });
    </script>
</x-landing-layout>
