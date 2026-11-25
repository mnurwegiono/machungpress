<?php $n = $data['berita']; ?>
<div class="max-w-[1000px] mx-auto px-4 md:px-10 py-8 w-full">
    <!-- Breadcrumbs -->
    <div class="flex items-center gap-2 mb-6 text-sm text-[#616f89] dark:text-gray-400">
        <a href="<?= BASEURL ?>" class="hover:text-primary transition-colors">Home</a>
        <span>/</span>
        <a href="<?= BASEURL ?>/berita" class="hover:text-primary transition-colors">Berita</a>
        <span>/</span>
        <span class="text-[#111318] dark:text-white font-medium">Detail</span>
    </div>

    <!-- Article Header -->
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-3">
            <span class="bg-primary/10 text-primary px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider"><?= htmlspecialchars($n['kategori']) ?></span>
            <span class="text-gray-500 dark:text-gray-400 text-sm"><?= date('d F Y', strtotime($n['tanggal'])) ?></span>
            <span class="text-gray-300 dark:text-gray-700">•</span>
            <span class="text-gray-500 dark:text-gray-400 text-sm">Penulis: <?= htmlspecialchars($n['penulis'] ? $n['penulis'] : 'Ma Chung Press') ?></span>
        </div>
        <h1 class="text-3xl md:text-5xl font-black text-[#111318] dark:text-white leading-tight mb-4">
            <?= htmlspecialchars($n['judul']) ?>
        </h1>
    </div>

    <!-- Banner Image -->
    <div class="w-full aspect-video rounded-xl overflow-hidden mb-8 shadow-md">
        <img src="<?= $n['gambar'] ? $n['gambar'] : 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=600&q=80' ?>" 
             alt="<?= htmlspecialchars($n['judul']) ?>" 
             class="w-full h-full object-cover"/>
    </div>

    <!-- Article Content -->
    <div class="prose prose-blue dark:prose-invert max-w-none text-gray-700 dark:text-gray-300 text-base md:text-lg leading-relaxed mb-16">
        <?= nl2br($n['konten']) ?>
    </div>

    <!-- Recommendations -->
    <hr class="border-gray-200 dark:border-gray-800 mb-10" />
    <h3 class="text-2xl font-bold text-[#111318] dark:text-white mb-6">Rekomendasi Berita Lain</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php foreach ($data['rekomendasi'] as $rec): ?>
            <?php if ($rec['id'] !== $n['id']): ?>
                <div class="flex flex-col h-full bg-white dark:bg-[#1a2130] rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden hover:shadow-lg transition-all group">
                    <div class="w-full aspect-video overflow-hidden">
                        <img src="<?= $rec['gambar'] ? $rec['gambar'] : 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=600&q=80' ?>" 
                             alt="<?= htmlspecialchars($rec['judul']) ?>" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"/>
                    </div>
                    <div class="p-5 flex flex-col flex-1 gap-2">
                        <span class="text-xs font-medium text-[#616f89] dark:text-gray-500"><?= date('d F Y', strtotime($rec['tanggal'])) ?></span>
                        <h4 class="text-[#111318] dark:text-white text-base font-bold leading-tight group-hover:text-primary transition-colors">
                            <a href="<?= BASEURL ?>/berita/detail/<?= $rec['id'] ?>"><?= htmlspecialchars($rec['judul']) ?></a>
                        </h4>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>
