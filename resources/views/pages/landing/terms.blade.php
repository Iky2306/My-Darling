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
                    <a href="{{ route('landing') }}#grafik" class="text-secondary hover:text-primary font-medium">Grafik</a>
                    <!-- <a href="{{ route('peta-petugas') }}" class="text-secondary hover:text-primary font-medium">Peta Petugas</a> -->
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
                <a href="{{ route('landing') }}#grafik" class="text-secondary hover:text-primary block py-2 font-medium">Grafik</a>
                <!-- <a href="{{ route('peta-petugas') }}" class="text-secondary hover:text-primary block py-2 font-medium">Peta Petugas</a> -->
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

    <!-- 📜 Konten Halaman -->
    <section class="bg-gray-50 py-16">
        <div class="container mx-auto max-w-4xl px-6">
            <h1 class="text-3xl font-bold text-primary mb-6">Syarat & Ketentuan Penggunaan</h1>

            <p class="text-gray-700 mb-4">
                Dengan mengakses website <strong>Bank Sampah “My Darling”</strong>, Anda dianggap telah membaca, memahami, dan menyetujui seluruh syarat serta ketentuan yang berlaku di bawah ini.
            </p>

            <h2 class="text-xl font-semibold mt-8 mb-2 text-secondary">1. Penggunaan Layanan</h2>
            <p class="text-gray-700">
                Website ini disediakan untuk membantu masyarakat dalam melakukan pengelolaan, penukaran, dan tabungan sampah secara transparan dan mudah. Pengguna wajib menggunakan layanan ini secara bijak dan sesuai peraturan yang berlaku.
            </p>

            <h2 class="text-xl font-semibold mt-8 mb-2 text-secondary">2. Kewajiban Pengguna</h2>
            <p class="text-gray-700">
                Pengguna wajib memberikan informasi yang benar dan akurat saat melakukan pendaftaran, menjaga kerahasiaan akun, serta tidak menggunakan sistem untuk tujuan yang melanggar hukum atau merugikan pihak lain.
            </p>

            <h2 class="text-xl font-semibold mt-8 mb-2 text-secondary">3. Tanggung Jawab</h2>
            <p class="text-gray-700">
                Pengelola tidak bertanggung jawab atas kehilangan data, gangguan teknis, atau kerugian akibat penyalahgunaan akun oleh pihak lain. Kami senantiasa berupaya menjaga keamanan dan stabilitas sistem demi kenyamanan pengguna.
            </p>

            <h2 class="text-xl font-semibold mt-8 mb-2 text-secondary">4. Perubahan Syarat & Ketentuan</h2>
            <p class="text-gray-700">
                Bank Sampah “My Darling” berhak memperbarui, menambah, atau mengubah isi dari halaman ini sewaktu-waktu tanpa pemberitahuan sebelumnya. Pengguna disarankan meninjau halaman ini secara berkala agar mengetahui perubahan yang berlaku.
            </p>

            <h2 class="text-xl font-semibold mt-8 mb-2 text-secondary">5. Persetujuan</h2>
            <p class="text-gray-700">
                Dengan melanjutkan penggunaan website ini, Anda menyetujui seluruh syarat dan ketentuan yang telah ditetapkan oleh pihak pengelola.
            </p>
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
                            <li><a href="{{ route('landing') }}#grafik" class="hover:text-primary">Grafik</a></li>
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
</x-landing-layout>
