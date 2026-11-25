<div class="max-w-[1200px] mx-auto px-4 md:px-10 py-8 w-full">
    <!-- Breadcrumbs -->
    <div class="flex items-center gap-2 mb-6 text-sm text-[#616f89] dark:text-gray-400">
        <a href="<?= BASEURL ?>" class="hover:text-primary transition-colors">Home</a>
        <span>/</span>
        <span class="text-[#111318] dark:text-white font-medium">Berita</span>
    </div>

    <!-- Title -->
    <div class="mb-8">
        <h1 class="text-3xl font-black text-[#111318] dark:text-white mb-2">Berita & Kegiatan Ma Chung Press</h1>
        <p class="text-gray-500 dark:text-gray-400">Dapatkan informasi rilis buku terbaru, pengumuman akademik, rilis pers, dan kegiatan ilmiah.</p>
    </div>

    <?php if (empty($data['berita'])): ?>
        <div class="bg-white dark:bg-[#1a2130] rounded-xl p-12 text-center border border-gray-100 dark:border-gray-800 shadow-sm">
            <span class="material-symbols-outlined !text-6xl text-gray-300 mb-4">newspaper</span>
            <h3 class="text-lg font-bold text-[#111318] dark:text-white mb-2">Belum Ada Berita</h3>
            <p class="text-gray-500 dark:text-gray-400 max-w-md mx-auto">Saat ini belum ada pengumuman atau berita yang dipublikasikan.</p>
        </div>
    <?php else: ?>
        <!-- Featured News Card (First Item) -->
        <?php $featured = $data['berita'][0]; ?>
        <div class="mb-10">
            <div class="flex flex-col gap-6 p-4 md:p-6 bg-white dark:bg-[#1a2130] rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 lg:flex-row overflow-hidden group hover:shadow-md transition-shadow duration-300">
                <div class="w-full lg:w-1/2 overflow-hidden rounded-lg">
                    <img src="<?= $featured['gambar'] ? $featured['gambar'] : 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=600&q=80' ?>" 
                         alt="<?= htmlspecialchars($featured['judul']) ?>" 
                         class="w-full h-64 lg:h-full object-cover group-hover:scale-105 transition-transform duration-500"/>
                </div>
                <div class="flex flex-col gap-4 justify-center lg:w-1/2 lg:p-6">
                    <div class="flex items-center gap-2">
                        <span class="bg-primary/10 text-primary px-2.5 py-1 rounded text-xs font-bold uppercase tracking-wider">Berita Utama</span>
                        <span class="text-[#616f89] dark:text-gray-400 text-sm"><?= date('d F Y', strtotime($featured['tanggal'])) ?></span>
                    </div>
                    <div class="flex flex-col gap-2 text-left">
                        <h2 class="text-[#111318] dark:text-white text-2xl md:text-3xl font-black leading-tight tracking-[-0.033em] group-hover:text-primary transition-colors">
                            <a href="<?= BASEURL ?>/berita/detail/<?= $featured['id'] ?>"><?= htmlspecialchars($featured['judul']) ?></a>
                        </h2>
                        <p class="text-[#616f89] dark:text-gray-300 text-sm md:text-base font-normal leading-relaxed line-clamp-3">
                            <?= htmlspecialchars(strip_tags($featured['konten'])) ?>
                        </p>
                    </div>
                    <a href="<?= BASEURL ?>/berita/detail/<?= $featured['id'] ?>" class="flex w-fit items-center justify-center overflow-hidden rounded-lg h-10 md:h-12 px-5 bg-primary hover:bg-blue-700 transition-colors text-white text-sm md:text-base font-bold leading-normal tracking-[0.015em]">
                        <span>Baca Selengkapnya</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Articles Grid (Remaining Items) -->
        <h3 class="text-xl font-bold text-[#111318] dark:text-white mb-6">Berita Lainnya</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php for ($i = 1; $i < count($data['berita']); $i++): ?>
                <?php $n = $data['berita'][$i]; ?>
                <div class="flex flex-col h-full bg-white dark:bg-[#1a2130] rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden hover:shadow-lg transition-all group">
                    <div class="w-full aspect-video overflow-hidden">
                        <img src="<?= $n['gambar'] ? $n['gambar'] : 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=600&q=80' ?>" 
                             alt="<?= htmlspecialchars($n['judul']) ?>" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"/>
                    </div>
                    <div class="flex flex-col flex-1 p-5 gap-3">
                        <div class="flex items-center justify-between text-xs font-medium">
                            <span class="text-primary bg-primary/10 px-2.5 py-1 rounded"><?= htmlspecialchars($n['kategori']) ?></span>
                            <span class="text-[#616f89] dark:text-gray-500"><?= date('d F Y', strtotime($n['tanggal'])) ?></span>
                        </div>
                        <h3 class="text-[#111318] dark:text-white text-lg font-bold leading-tight tracking-[-0.015em] group-hover:text-primary transition-colors">
                            <a href="<?= BASEURL ?>/berita/detail/<?= $n['id'] ?>"><?= htmlspecialchars($n['judul']) ?></a>
                        </h3>
                        <p class="text-[#616f89] dark:text-gray-400 text-sm font-normal leading-relaxed line-clamp-3">
                            <?= htmlspecialchars(strip_tags($n['konten'])) ?>
                        </p>
                        <div class="mt-auto pt-4 flex items-center gap-2 text-primary font-bold text-sm">
                            <a href="<?= BASEURL ?>/berita/detail/<?= $n['id'] ?>" class="flex items-center gap-1 hover:underline">
                                Baca Artikel <span class="material-symbols-outlined text-base">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</div>
