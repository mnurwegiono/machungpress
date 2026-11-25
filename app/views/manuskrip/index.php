<div class="max-w-[1200px] mx-auto px-4 md:px-10 py-8 w-full flex flex-col gap-12">
    <!-- Hero Section -->
    <div class="@container rounded-xl overflow-hidden shadow-sm">
        <div class="flex min-h-[360px] flex-col gap-6 bg-cover bg-center bg-no-repeat items-center justify-center p-8 text-center relative" style='background-image: linear-gradient(rgba(17, 82, 212, 0.85) 0%, rgba(16, 22, 34, 0.8) 100%), url("https://lh3.googleusercontent.com/aida-public/AB6AXuCFZ4SYLORFDvcIxqMd3HNo4w6lWWE3EVPknUGRIrTLsFdMaiUXCkitsDNVd5lPQcMHqXp72Xg9Y6RD8jHOLubUSLO9aQVHDVfT9CwkucZ-U0lW625J-PHqQXcGYSCqGN-uqihvcT8loItgxjrXSitsD8IcUz34PDS4QYPuNVKaDPG_FfLqAnirFmNLh7oG0OFmWsVReuamXrKGkQCwlFQcHtiNn_fVKBKz8T2-WT6nCTmV7WgP-y4dF_EuvY28MQ6SBxldqzQFMPov");'>
            <div class="flex flex-col gap-4 max-w-[720px] relative z-10">
                <h1 class="text-white text-4xl md:text-5xl font-black leading-tight tracking-[-0.033em]">
                    Kirim Manuskrip Anda
                </h1>
                <p class="text-white/90 text-base md:text-lg font-normal leading-relaxed">
                    Bergabunglah dengan penulis-penulis terbaik dan terbitkan karya ilmiah Anda bersama Ma Chung Press. Kami memfasilitasi penerbitan buku ajar, monograf, dan jurnal ilmiah bereputasi.
                </p>
            </div>
            <div class="flex gap-4 relative z-10 mt-2">
                <button class="flex items-center justify-center rounded-lg h-12 px-6 bg-white text-primary text-base font-bold hover:bg-gray-100 transition-colors" onclick="document.getElementById('submission-form').scrollIntoView({behavior: 'smooth'})">
                    Mulai Pengajuan
                </button>
            </div>
        </div>
    </div>

    <?php if (isset($_SESSION['flash'])): ?>
        <div class="p-4 rounded-xl font-bold flex items-center gap-2 <?= $_SESSION['flash']['type'] === 'success' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300' : 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300' ?>">
            <span class="material-symbols-outlined"><?= $_SESSION['flash']['type'] === 'success' ? 'check_circle' : 'error' ?></span>
            <span><?= $_SESSION['flash']['message'] ?></span>
            <?php unset($_SESSION['flash']); ?>
        </div>
    <?php endif; ?>

    <div class="flex flex-col lg:flex-row gap-12">
        <!-- Main Content Column -->
        <div class="flex-1 flex flex-col gap-10">
            <!-- Templates Section -->
            <section class="flex flex-col gap-6" id="templates">
                <div class="flex flex-col gap-2">
                    <h2 class="text-[#111318] dark:text-white text-2xl font-bold leading-tight">Unduh Template</h2>
                    <p class="text-[#616f89] dark:text-gray-400 text-base">Pastikan naskah Anda sesuai dengan standar kami dengan menggunakan template resmi berikut.</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <a class="flex gap-4 rounded-xl border border-[#dbdfe6] dark:border-gray-700 bg-white dark:bg-[#1a2230] p-5 hover:border-primary hover:shadow-md transition-all group" href="#">
                        <div class="text-primary bg-primary/10 p-3 rounded-lg h-fit group-hover:bg-primary group-hover:text-white transition-colors">
                            <span class="material-symbols-outlined text-[28px]">description</span>
                        </div>
                        <div class="flex flex-col gap-1">
                            <h3 class="text-[#111318] dark:text-white text-lg font-bold">Template Buku Ajar</h3>
                            <p class="text-[#616f89] dark:text-gray-400 text-sm">Format .docx untuk penyusunan buku ajar universitas.</p>
                            <span class="text-primary text-sm font-bold mt-2 flex items-center gap-1">Download <span class="material-symbols-outlined text-[16px]">download</span></span>
                        </div>
                    </a>
                    <a class="flex gap-4 rounded-xl border border-[#dbdfe6] dark:border-gray-700 bg-white dark:bg-[#1a2230] p-5 hover:border-primary hover:shadow-md transition-all group" href="#">
                        <div class="text-primary bg-primary/10 p-3 rounded-lg h-fit group-hover:bg-primary group-hover:text-white transition-colors">
                            <span class="material-symbols-outlined text-[28px]">article</span>
                        </div>
                        <div class="flex flex-col gap-1">
                            <h3 class="text-[#111318] dark:text-white text-lg font-bold">Template Monograf</h3>
                            <p class="text-[#616f89] dark:text-gray-400 text-sm">Format .docx untuk penyusunan monograf hasil penelitian.</p>
                            <span class="text-primary text-sm font-bold mt-2 flex items-center gap-1">Download <span class="material-symbols-outlined text-[16px]">download</span></span>
                        </div>
                    </a>
                </div>
            </section>

            <!-- Guidelines Accordions -->
            <section class="flex flex-col gap-6" id="guidelines">
                <h2 class="text-[#111318] dark:text-white text-2xl font-bold leading-tight border-b border-[#f0f2f4] dark:border-gray-800 pb-3">Panduan & Persyaratan</h2>
                <div class="flex flex-col gap-3">
                    <details class="flex flex-col rounded-lg border border-[#dbdfe6] dark:border-gray-700 bg-white dark:bg-[#1a2230] px-5 py-2 group" open>
                        <summary class="flex cursor-pointer items-center justify-between py-3 list-none">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-primary">format_shapes</span>
                                <p class="text-[#111318] dark:text-white text-base font-bold">Persyaratan Format Naskah</p>
                            </div>
                            <span class="material-symbols-outlined text-[#616f89] transition-transform group-open:rotate-180">expand_more</span>
                        </summary>
                        <div class="text-[#616f89] dark:text-gray-300 text-sm leading-relaxed pb-4 pl-9 border-t border-transparent group-open:border-[#f0f2f4] dark:group-open:border-gray-800 pt-2">
                            <ul class="list-disc space-y-2">
                                <li>Naskah harus diketik dalam format Microsoft Word (.doc/.docx).</li>
                                <li>Font Times New Roman atau Cambria ukuran 12, spasi 1.5.</li>
                                <li>Margin halaman: Atas 3cm, Bawah 3cm, Kiri 4cm, Kanan 3cm (ukuran A4).</li>
                                <li>Panjang naskah buku minimal 50 halaman, jurnal 10-15 halaman.</li>
                                <li>Gambar dan tabel harus memiliki resolusi tinggi (min. 300 dpi).</li>
                            </ul>
                        </div>
                    </details>
                    <details class="flex flex-col rounded-lg border border-[#dbdfe6] dark:border-gray-700 bg-white dark:bg-[#1a2230] px-5 py-2 group">
                        <summary class="flex cursor-pointer items-center justify-between py-3 list-none">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-primary">style</span>
                                <p class="text-[#111318] dark:text-white text-base font-bold">Gaya Sitasi (Citation Style)</p>
                            </div>
                            <span class="material-symbols-outlined text-[#616f89] transition-transform group-open:rotate-180">expand_more</span>
                        </summary>
                        <div class="text-[#616f89] dark:text-gray-300 text-sm leading-relaxed pb-4 pl-9 border-t border-transparent group-open:border-[#f0f2f4] dark:group-open:border-gray-800 pt-2">
                            <p class="mb-2">Ma Chung Press menggunakan gaya selingkung APA (American Psychological Association) Edisi ke-7.</p>
                            <p>Disarankan menggunakan aplikasi manajemen referensi seperti Mendeley atau Zotero untuk memastikan konsistensi sitasi.</p>
                        </div>
                    </details>
                </div>
            </section>
        </div>

        <!-- Form Column -->
        <div class="w-full lg:w-[480px]">
            <div class="sticky top-24 bg-white dark:bg-[#1a2230] border border-[#dbdfe6] dark:border-gray-700 rounded-xl p-6 shadow-sm" id="submission-form">
                <div class="mb-6">
                    <h3 class="text-xl font-bold text-[#111318] dark:text-white">Formulir Pengajuan Online</h3>
                    <p class="text-sm text-[#616f89] dark:text-gray-400 mt-1">Lengkapi data di bawah untuk mengirim naskah.</p>
                </div>
                <form action="<?= BASEURL ?>/manuskrip" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
                        <?= Csrf::getInputField() ?>
                    <!-- Name -->
                    <div class="flex flex-col gap-1">
                        <label class="text-sm font-bold text-[#111318] dark:text-gray-200">Nama Penulis Utama</label>
                        <input required name="nama" class="w-full rounded-lg border-[#dbdfe6] dark:border-gray-600 bg-[#f0f2f4] dark:bg-gray-800 text-[#111318] dark:text-white p-3 text-sm focus:border-primary focus:ring-primary" placeholder="Nama Lengkap dengan Gelar" type="text"/>
                    </div>
                    <!-- Email -->
                    <div class="flex flex-col gap-1">
                        <label class="text-sm font-bold text-[#111318] dark:text-gray-200">Email Korespondensi</label>
                        <input required name="email" class="w-full rounded-lg border-[#dbdfe6] dark:border-gray-600 bg-[#f0f2f4] dark:bg-gray-800 text-[#111318] dark:text-white p-3 text-sm focus:border-primary focus:ring-primary" placeholder="contoh@universitas.ac.id" type="email"/>
                    </div>
                    <!-- Phone -->
                    <div class="flex flex-col gap-1">
                        <label class="text-sm font-bold text-[#111318] dark:text-gray-200">Telepon / WhatsApp</label>
                        <input required name="telepon" class="w-full rounded-lg border-[#dbdfe6] dark:border-gray-600 bg-[#f0f2f4] dark:bg-gray-800 text-[#111318] dark:text-white p-3 text-sm focus:border-primary focus:ring-primary" placeholder="Contoh: 08123456789" type="text"/>
                    </div>
                    <!-- Category -->
                    <div class="flex flex-col gap-1">
                        <label class="text-sm font-bold text-[#111318] dark:text-gray-200">Kategori Naskah</label>
                        <select required name="kategori" class="w-full rounded-lg border-[#dbdfe6] dark:border-gray-600 bg-[#f0f2f4] dark:bg-gray-800 text-[#111318] dark:text-white p-3 text-sm focus:border-primary focus:ring-primary">
                            <option value="Buku Ajar">Buku Ajar</option>
                            <option value="Buku Referensi">Buku Referensi</option>
                            <option value="Monograf">Monograf (Buku Hasil Penelitian)</option>
                            <option value="Esai & Sastra">Esai & Sastra</option>
                            <option value="Karya Ilmiah / Prosiding">Karya Ilmiah / Prosiding</option>
                            <option value="Fiksi / Cerita Rakyat">Fiksi / Cerita Rakyat</option>
                            <option value="Jurnal Ilmiah">Jurnal Ilmiah</option>
                        </select>
                    </div>
                    <!-- Title -->
                    <div class="flex flex-col gap-1">
                        <label class="text-sm font-bold text-[#111318] dark:text-gray-200">Judul Naskah</label>
                        <input required name="judul" class="w-full rounded-lg border-[#dbdfe6] dark:border-gray-600 bg-[#f0f2f4] dark:bg-gray-800 text-[#111318] dark:text-white p-3 text-sm focus:border-primary focus:ring-primary" placeholder="Judul lengkap naskah Anda" type="text"/>
                    </div>
                    <!-- Abstract -->
                    <div class="flex flex-col gap-1">
                        <label class="text-sm font-bold text-[#111318] dark:text-gray-200">Abstrak Singkat</label>
                        <textarea required name="abstrak" class="w-full rounded-lg border-[#dbdfe6] dark:border-gray-600 bg-[#f0f2f4] dark:bg-gray-800 text-[#111318] dark:text-white p-3 text-sm focus:border-primary focus:ring-primary" placeholder="Maksimal 250 kata" rows="3"></textarea>
                    </div>
                    <!-- File Upload Area -->
                    <div class="flex flex-col gap-1 mt-2">
                        <label class="text-sm font-bold text-[#111318] dark:text-gray-200">Unggah File Naskah</label>
                        <div class="relative flex flex-col items-center justify-center w-full h-32 border-2 border-[#dbdfe6] dark:border-gray-600 border-dashed rounded-lg cursor-pointer bg-white dark:bg-gray-800 hover:bg-[#f8f9fa] dark:hover:bg-gray-700 transition-colors group">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6 text-center">
                                <span class="material-symbols-outlined text-[#616f89] mb-2 group-hover:text-primary transition-colors">cloud_upload</span>
                                <p class="mb-1 text-sm text-[#616f89]"><span class="font-semibold text-primary">Klik untuk upload</span></p>
                                <p class="text-xs text-[#616f89]">DOC, DOCX, atau PDF (Maks. 10MB)</p>
                            </div>
                            <input required name="naskah" class="absolute inset-0 opacity-0 cursor-pointer" type="file" accept=".doc,.docx,.pdf"/>
                        </div>
                    </div>
                    <!-- Submit -->
                    <button class="mt-4 flex w-full cursor-pointer items-center justify-center rounded-lg h-12 px-5 bg-primary hover:bg-blue-700 transition-colors text-white text-base font-bold leading-normal tracking-[0.015em] shadow-sm" type="submit">
                        <span class="truncate">Kirim Pengajuan</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
