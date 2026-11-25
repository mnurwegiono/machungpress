<div class="max-w-[1200px] mx-auto px-4 sm:px-10 py-8 w-full">
    <!-- Breadcrumbs -->
    <div class="mb-6">
        <div class="flex flex-wrap gap-2 items-center text-sm text-[#616f89] dark:text-gray-400">
            <a class="hover:text-primary transition-colors text-sm font-medium" href="<?= BASEURL ?>">Beranda</a>
            <span class="material-symbols-outlined text-sm">chevron_right</span>
            <span class="text-[#111318] dark:text-gray-200 text-sm font-medium">Pusat Bantuan & FAQ</span>
        </div>
    </div>

    <!-- Page Heading -->
    <div class="mb-12">
        <h1 class="text-[#111318] dark:text-white text-3xl md:text-4xl font-black leading-tight tracking-[-0.033em]">Pusat Bantuan & FAQ</h1>
        <p class="text-[#616f89] dark:text-gray-400 text-lg font-normal leading-normal">Temukan jawaban cepat untuk pertanyaan umum seputar layanan, pemesanan, dan penerbitan di Ma Chung Press.</p>
    </div>

    <!-- Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
        <!-- Sidebar Navigation -->
        <aside class="lg:col-span-4 lg:sticky lg:top-24">
            <div class="bg-white dark:bg-[#1a202c] rounded-xl border border-[#e5e7eb] dark:border-gray-800 p-2 shadow-sm">
                <nav class="flex flex-col gap-1">
                    <a class="flex items-center gap-3 rounded-lg bg-primary/10 px-4 py-3 text-primary dark:text-blue-400 transition-colors" href="#">
                        <span class="material-symbols-outlined text-xl">info</span>
                        <span class="text-sm font-bold">Umum</span>
                    </a>
                    <a class="flex items-center gap-3 rounded-lg px-4 py-3 text-[#616f89] dark:text-gray-400 hover:bg-[#f0f2f4] dark:hover:bg-gray-800 hover:text-[#111318] dark:hover:text-white transition-colors" href="<?= BASEURL ?>/buku">
                        <span class="material-symbols-outlined text-xl">shopping_cart</span>
                        <span class="text-sm font-medium">Pembelian & Pemesanan</span>
                    </a>
                    <a class="flex items-center gap-3 rounded-lg px-4 py-3 text-[#616f89] dark:text-gray-400 hover:bg-[#f0f2f4] dark:hover:bg-gray-800 hover:text-[#111318] dark:hover:text-white transition-colors" href="<?= BASEURL ?>/manuskrip">
                        <span class="material-symbols-outlined text-xl">article</span>
                        <span class="text-sm font-medium">Penerbitan Naskah</span>
                    </a>
                </nav>
            </div>
            <!-- Quick Contact Card -->
            <div class="mt-6 hidden lg:block rounded-xl bg-gradient-to-br from-primary to-[#0d3ea0] p-6 text-white shadow-lg relative overflow-hidden">
                <div class="relative z-10 flex flex-col gap-4">
                    <h3 class="text-lg font-bold">Butuh Bantuan Langsung?</h3>
                    <p class="text-blue-100 text-sm opacity-90">Tim kami siap membantu Anda Senin-Jumat, 08:00 - 16:00.</p>
                    <a href="<?= BASEURL ?>/halaman/kontak" class="mt-2 text-center w-full rounded-lg bg-white/20 backdrop-blur-sm py-2 px-4 text-sm font-bold hover:bg-white/30 transition-colors border border-white/30">
                        Hubungi WhatsApp
                    </a>
                </div>
                <div class="absolute -right-6 -bottom-6 w-24 h-24 rounded-full bg-white/10 blur-xl"></div>
                <div class="absolute -left-6 -top-6 w-24 h-24 rounded-full bg-blue-400/20 blur-xl"></div>
            </div>
        </aside>

        <!-- FAQ List Content -->
        <div class="lg:col-span-8 flex flex-col gap-6">
            <div class="flex items-center justify-between pb-2 border-b border-[#e5e7eb] dark:border-gray-800 mb-2">
                <h3 class="text-xl font-bold text-[#111318] dark:text-white">Pertanyaan Umum</h3>
                <span class="text-sm text-[#616f89] dark:text-gray-500">5 Artikel</span>
            </div>

            <!-- FAQ Item 1 -->
            <details class="group bg-white dark:bg-[#1a202c] rounded-xl border border-[#e5e7eb] dark:border-gray-800 overflow-hidden shadow-sm hover:shadow-md transition-all duration-200" open>
                <summary class="flex items-center justify-between cursor-pointer p-5 sm:p-6 bg-white dark:bg-[#1a202c] select-none">
                    <span class="text-base sm:text-lg font-bold text-[#111318] dark:text-white group-hover:text-primary transition-colors">Apa itu Ma Chung Press?</span>
                    <div class="flex items-center justify-center w-8 h-8 rounded-full bg-[#f0f2f4] dark:bg-gray-800 text-[#616f89] dark:text-gray-400 group-hover:bg-primary/10 group-hover:text-primary transition-all">
                        <span class="material-symbols-outlined expand-icon transition-transform duration-300">expand_more</span>
                    </div>
                </summary>
                <div class="px-5 sm:px-6 pb-6 pt-0 text-[#4b5563] dark:text-gray-300 leading-relaxed text-sm sm:text-base border-t border-transparent group-open:border-[#f0f2f4] dark:group-open:border-gray-800">
                    <div class="pt-4">
                        Ma Chung Press adalah unit penerbitan di bawah Universitas Ma Chung yang berfokus pada penerbitan buku ajar, buku referensi, monograf, dan karya ilmiah lainnya. Kami berkomitmen untuk menyebarluaskan pengetahuan dan hasil riset berkualitas kepada masyarakat luas.
                    </div>
                </div>
            </details>

            <!-- FAQ Item 2 -->
            <details class="group bg-white dark:bg-[#1a202c] rounded-xl border border-[#e5e7eb] dark:border-gray-800 overflow-hidden shadow-sm hover:shadow-md transition-all duration-200">
                <summary class="flex items-center justify-between cursor-pointer p-5 sm:p-6 bg-white dark:bg-[#1a202c] select-none">
                    <span class="text-base sm:text-lg font-bold text-[#111318] dark:text-white group-hover:text-primary transition-colors">Bagaimana cara membeli buku di Ma Chung Press?</span>
                    <div class="flex items-center justify-center w-8 h-8 rounded-full bg-[#f0f2f4] dark:bg-gray-800 text-[#616f89] dark:text-gray-400 group-hover:bg-primary/10 group-hover:text-primary transition-all">
                        <span class="material-symbols-outlined expand-icon transition-transform duration-300">expand_more</span>
                    </div>
                </summary>
                <div class="px-5 sm:px-6 pb-6 pt-0 text-[#4b5563] dark:text-gray-300 leading-relaxed text-sm sm:text-base border-t border-transparent group-open:border-[#f0f2f4] dark:group-open:border-gray-800">
                    <div class="pt-4">
                        Anda dapat membeli buku melalui halaman "Katalog Buku" di website ini. Pilih buku yang Anda inginkan, klik tombol beli, dan ikuti instruksi pembayaran. Konfirmasi pembayaran akan diverifikasi oleh sistem kami.
                    </div>
                </div>
            </details>

            <!-- FAQ Item 3 -->
            <details class="group bg-white dark:bg-[#1a202c] rounded-xl border border-[#e5e7eb] dark:border-gray-800 overflow-hidden shadow-sm hover:shadow-md transition-all duration-200">
                <summary class="flex items-center justify-between cursor-pointer p-5 sm:p-6 bg-white dark:bg-[#1a202c] select-none">
                    <span class="text-base sm:text-lg font-bold text-[#111318] dark:text-white group-hover:text-primary transition-colors">Apakah Ma Chung Press menerima naskah dari luar?</span>
                    <div class="flex items-center justify-center w-8 h-8 rounded-full bg-[#f0f2f4] dark:bg-gray-800 text-[#616f89] dark:text-gray-400 group-hover:bg-primary/10 group-hover:text-primary transition-all">
                        <span class="material-symbols-outlined expand-icon transition-transform duration-300">expand_more</span>
                    </div>
                </summary>
                <div class="px-5 sm:px-6 pb-6 pt-0 text-[#4b5563] dark:text-gray-300 leading-relaxed text-sm sm:text-base border-t border-transparent group-open:border-[#f0f2f4] dark:group-open:border-gray-800">
                    <div class="pt-4">
                        Ya, kami menerima naskah dari penulis internal maupun eksternal selama memenuhi standar akademik dan editorial kami. Silakan kunjungi halaman "Kirim Manuskrip" untuk melakukan pendaftaran naskah.
                    </div>
                </div>
            </details>

            <!-- FAQ Item 4 -->
            <details class="group bg-white dark:bg-[#1a202c] rounded-xl border border-[#e5e7eb] dark:border-gray-800 overflow-hidden shadow-sm hover:shadow-md transition-all duration-200">
                <summary class="flex items-center justify-between cursor-pointer p-5 sm:p-6 bg-white dark:bg-[#1a202c] select-none">
                    <span class="text-base sm:text-lg font-bold text-[#111318] dark:text-white group-hover:text-primary transition-colors">Metode pembayaran apa saja yang tersedia?</span>
                    <div class="flex items-center justify-center w-8 h-8 rounded-full bg-[#f0f2f4] dark:bg-gray-800 text-[#616f89] dark:text-gray-400 group-hover:bg-primary/10 group-hover:text-primary transition-all">
                        <span class="material-symbols-outlined expand-icon transition-transform duration-300">expand_more</span>
                    </div>
                </summary>
                <div class="px-5 sm:px-6 pb-6 pt-0 text-[#4b5563] dark:text-gray-300 leading-relaxed text-sm sm:text-base border-t border-transparent group-open:border-[#f0f2f4] dark:group-open:border-gray-800">
                    <div class="pt-4">
                        Kami menerima pembayaran melalui transfer bank (Virtual Account BCA, Mandiri, BNI) dan dompet digital saat melakukan checkout pesanan.
                    </div>
                </div>
            </details>

            <!-- FAQ Item 5 -->
            <details class="group bg-white dark:bg-[#1a202c] rounded-xl border border-[#e5e7eb] dark:border-gray-800 overflow-hidden shadow-sm hover:shadow-md transition-all duration-200">
                <summary class="flex items-center justify-between cursor-pointer p-5 sm:p-6 bg-white dark:bg-[#1a202c] select-none">
                    <span class="text-base sm:text-lg font-bold text-[#111318] dark:text-white group-hover:text-primary transition-colors">Berapa lama proses pengiriman buku?</span>
                    <div class="flex items-center justify-center w-8 h-8 rounded-full bg-[#f0f2f4] dark:bg-gray-800 text-[#616f89] dark:text-gray-400 group-hover:bg-primary/10 group-hover:text-primary transition-all">
                        <span class="material-symbols-outlined expand-icon transition-transform duration-300">expand_more</span>
                    </div>
                </summary>
                <div class="px-5 sm:px-6 pb-6 pt-0 text-[#4b5563] dark:text-gray-300 leading-relaxed text-sm sm:text-base border-t border-transparent group-open:border-[#f0f2f4] dark:group-open:border-gray-800">
                    <div class="pt-4">
                        Untuk wilayah Malang Raya, pengiriman berkisar 1-2 hari kerja. Untuk luar kota/pulau biasanya 3-7 hari kerja tergantung opsi kurir yang dipilih.
                    </div>
                </div>
            </details>

            <!-- Support Banner Bottom -->
            <div class="mt-8 p-8 rounded-2xl bg-[#f0f2f4] dark:bg-[#1a202c] flex flex-col md:flex-row items-center justify-between gap-6 border border-[#e5e7eb] dark:border-gray-800">
                <div class="flex items-center gap-4">
                    <div class="bg-white dark:bg-gray-800 p-3 rounded-full shadow-sm text-primary">
                        <span class="material-symbols-outlined text-3xl">support_agent</span>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold text-[#111318] dark:text-white">Tidak menemukan jawaban?</h4>
                        <p class="text-[#616f89] dark:text-gray-400 text-sm">Tim support kami siap membantu menyelesaikan kendala Anda.</p>
                    </div>
                </div>
                <a href="<?= BASEURL ?>/halaman/kontak" class="flex items-center justify-center h-12 px-6 rounded-lg bg-primary hover:bg-blue-700 text-white font-bold transition-all shadow-md shrink-0">
                    Kirim Tiket Bantuan
                </a>
            </div>
        </div>
    </div>
</div>
