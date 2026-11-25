<div class="max-w-[1200px] mx-auto px-4 sm:px-10 py-8 w-full">
    <!-- Breadcrumbs -->
    <div class="mb-6">
        <div class="flex flex-wrap gap-2 items-center text-sm text-[#616f89] dark:text-gray-400">
            <a class="hover:text-primary transition-colors text-sm font-medium" href="<?= BASEURL ?>">Beranda</a>
            <span class="material-symbols-outlined text-sm">chevron_right</span>
            <span class="text-[#111318] dark:text-gray-200 text-sm font-medium">Hubungi Kami</span>
        </div>
    </div>

    <!-- Page Heading -->
    <div class="mb-12">
        <h1 class="text-[#111318] dark:text-white text-3xl md:text-4xl font-black leading-tight tracking-[-0.033em]">Hubungi Kami</h1>
        <p class="text-[#616f89] dark:text-gray-400 text-lg font-normal leading-normal">Silakan kirimkan pertanyaan, saran, atau kebutuhan kerjasama Anda. Kami siap membantu Anda.</p>
    </div>

    <?php if (isset($_SESSION['flash'])): ?>
        <div class="mb-8 p-4 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 rounded-xl font-bold flex items-center gap-2">
            <span class="material-symbols-outlined">check_circle</span>
            <span><?= $_SESSION['flash']['message'] ?></span>
            <?php unset($_SESSION['flash']); ?>
        </div>
    <?php endif; ?>

    <!-- Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
        <!-- Left Column: Info Cards & Map -->
        <div class="flex flex-col gap-6 w-full">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-3 rounded-xl border border-[#e5e7eb] dark:border-gray-800 bg-white dark:bg-[#1a202c] p-6 shadow-sm hover:shadow-md transition-shadow">
                    <div class="text-primary bg-primary/10 w-fit p-3 rounded-full flex items-center justify-center">
                        <span class="material-symbols-outlined text-[24px]">location_on</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <h2 class="text-[#111318] dark:text-white text-lg font-bold leading-tight">Alamat Kantor</h2>
                        <p class="text-[#616f89] dark:text-gray-400 text-sm font-normal leading-relaxed">
                            Universitas Ma Chung<br/>
                            Villa Puncak Tidar N-01,<br/>
                            Malang, Jawa Timur 65151
                        </p>
                    </div>
                </div>

                <div class="flex flex-col gap-3 rounded-xl border border-[#e5e7eb] dark:border-gray-800 bg-white dark:bg-[#1a202c] p-6 shadow-sm hover:shadow-md transition-shadow">
                    <div class="text-primary bg-primary/10 w-fit p-3 rounded-full flex items-center justify-center">
                        <span class="material-symbols-outlined text-[24px]">mail</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <h2 class="text-[#111318] dark:text-white text-lg font-bold leading-tight">Email</h2>
                        <p class="text-[#616f89] dark:text-gray-400 text-sm font-normal leading-relaxed">
                            machung.press@machung.ac.id
                        </p>
                        <a class="text-primary text-sm font-medium mt-1 hover:underline" href="mailto:machung.press@machung.ac.id">Kirim Email →</a>
                    </div>
                </div>

                <div class="flex flex-col gap-3 rounded-xl border border-[#e5e7eb] dark:border-gray-800 bg-white dark:bg-[#1a202c] p-6 shadow-sm hover:shadow-md transition-shadow">
                    <div class="text-primary bg-primary/10 w-fit p-3 rounded-full flex items-center justify-center">
                        <span class="material-symbols-outlined text-[24px]">call</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <h2 class="text-[#111318] dark:text-white text-lg font-bold leading-tight">Telepon</h2>
                        <p class="text-[#616f89] dark:text-gray-400 text-sm font-normal leading-relaxed">
                            +62 341 550 171
                        </p>
                        <p class="text-[#616f89] dark:text-gray-400 text-xs mt-1">
                            Senin - Jumat, 08:00 - 16:00
                        </p>
                    </div>
                </div>

                <div class="flex flex-col gap-3 rounded-xl border border-[#e5e7eb] dark:border-gray-800 bg-white dark:bg-[#1a202c] p-6 shadow-sm hover:shadow-md transition-shadow">
                    <div class="text-primary bg-primary/10 w-fit p-3 rounded-full flex items-center justify-center">
                        <span class="material-symbols-outlined text-[24px]">share</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <h2 class="text-[#111318] dark:text-white text-lg font-bold leading-tight">Sosial Media</h2>
                        <div class="flex gap-4 mt-2">
                            <a href="#" class="w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center text-gray-600 dark:text-gray-300 hover:bg-primary hover:text-white transition-colors">
                                <span class="material-symbols-outlined !text-sm">public</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Map Mockup -->
            <div class="w-full rounded-xl overflow-hidden shadow-sm border border-[#e5e7eb] dark:border-gray-700 bg-white dark:bg-[#1a202c]">
                <div class="w-full bg-center bg-no-repeat aspect-video bg-cover object-cover" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDe6ez7Zx2_rYXouv5s4-p5EgswrhUWBLrQGK52acUDQhnkliiu8MfqqZ1JCRaEShkCxQBOeIUnO6JcNEZ15LKHh5wC89NQmcAm36dnd-mO0dYq7GjsX-deaMJtfmU0bdsktx17NytHaJCJr2QoglYxp8VLwzrcfCYXDi_PP6kZCXr4mXnlsrIoAM1H3D_jDe96NWYyH5q6SCKLx0KeGZCA9DeZ_buPH3FWPHpHbggdeKjEqqCcNWP8zobpJ1tFKVoFqHUH0xPfpepr");'>
                    <div class="w-full h-full bg-black/30 flex items-center justify-center group cursor-pointer relative">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <a href="https://maps.google.com/?q=Universitas+Ma+Chung" target="_blank" class="bg-white text-[#111318] px-6 py-3 rounded-full font-bold flex items-center gap-2 shadow-lg hover:scale-105 transition-transform z-10">
                            <span class="material-symbols-outlined text-primary">map</span>
                            Lihat di Google Maps
                        </a>
                        <div class="absolute bottom-4 left-4 text-white">
                            <p class="font-bold text-lg">Universitas Ma Chung</p>
                            <p class="text-sm opacity-90">Malang, Indonesia</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Form -->
        <div class="flex flex-col w-full">
            <div class="bg-white dark:bg-[#1a202c] rounded-xl p-8 border border-[#e5e7eb] dark:border-gray-700 shadow-sm sticky top-24">
                <div class="flex flex-col gap-2 mb-8">
                    <h3 class="text-[#111318] dark:text-white text-2xl font-bold leading-tight">Kirim Pesan</h3>
                    <p class="text-[#616f89] dark:text-gray-400 text-sm">
                        Isi formulir di bawah ini dan tim kami akan segera membalas pesan Anda dalam 1x24 jam kerja.
                    </p>
                </div>
                <form action="<?= BASEURL ?>/halaman/kontak" method="POST" class="flex flex-col gap-5">
                        <?= Csrf::getInputField() ?>
                    <div class="flex flex-col gap-2">
                        <label class="text-[#111318] dark:text-gray-200 text-sm font-medium leading-normal" for="name">Nama Lengkap</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <span class="material-symbols-outlined text-[20px]">person</span>
                            </div>
                            <input required name="name" class="form-input w-full rounded-lg border border-[#dbdfe6] dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-[#111318] dark:text-white placeholder:text-gray-400 pl-10 pr-4 py-3 text-sm focus:border-primary focus:ring-1 focus:ring-primary transition-all" id="name" placeholder="Masukkan nama Anda" type="text"/>
                        </div>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="text-[#111318] dark:text-gray-200 text-sm font-medium leading-normal" for="email">Alamat Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <span class="material-symbols-outlined text-[20px]">alternate_email</span>
                            </div>
                            <input required name="email" class="form-input w-full rounded-lg border border-[#dbdfe6] dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-[#111318] dark:text-white placeholder:text-gray-400 pl-10 pr-4 py-3 text-sm focus:border-primary focus:ring-1 focus:ring-primary transition-all" id="email" placeholder="nama@email.com" type="email"/>
                        </div>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="text-[#111318] dark:text-gray-200 text-sm font-medium leading-normal" for="subject">Subjek</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <span class="material-symbols-outlined text-[20px]">label</span>
                            </div>
                            <select required name="subject" class="form-select w-full rounded-lg border border-[#dbdfe6] dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-[#111318] dark:text-white pl-10 pr-10 py-3 text-sm focus:border-primary focus:ring-1 focus:ring-primary transition-all appearance-none" id="subject">
                                <option disabled selected value="">Pilih kategori pertanyaan</option>
                                <option value="umum">Pertanyaan Umum</option>
                                <option value="penerbitan">Penerbitan Buku</option>
                                <option value="jurnal">Jurnal Ilmiah</option>
                                <option value="kerjasama">Kerjasama</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="text-[#111318] dark:text-gray-200 text-sm font-medium leading-normal" for="message">Pesan</label>
                        <textarea required name="message" class="form-textarea w-full rounded-lg border border-[#dbdfe6] dark:border-gray-600 bg-gray-50 dark:bg-gray-800 text-[#111318] dark:text-white placeholder:text-gray-400 p-4 text-sm focus:border-primary focus:ring-1 focus:ring-primary transition-all resize-none" id="message" placeholder="Tuliskan detail pertanyaan atau kebutuhan Anda disini..." rows="5"></textarea>
                    </div>
                    <button class="mt-2 flex w-full cursor-pointer items-center justify-center rounded-lg h-12 px-5 bg-primary hover:bg-blue-700 transition-colors text-white text-base font-bold leading-normal tracking-[0.015em] shadow-sm" type="submit">
                        <span class="truncate">Kirim Pesan</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
