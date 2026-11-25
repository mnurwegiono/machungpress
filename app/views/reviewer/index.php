<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-[1240px] mx-auto px-4">
        
        <!-- Header Section -->
        <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="inline-block px-4 py-1.5 bg-orange-100 text-orange-800 rounded-full text-xs font-bold uppercase tracking-wider mb-3">Portal Akademis</span>
                <h1 class="text-3xl md:text-4xl font-black text-gray-900 mb-2">Dasbor Reviewer</h1>
                <p class="text-gray-500 max-w-2xl">Selamat datang, <?= htmlspecialchars($_SESSION['user_nama']) ?>. Di bawah ini adalah daftar naskah manuskrip yang ditugaskan kepada Anda untuk ditinjau kelayakan publikasinya.</p>
            </div>
            <div class="flex items-center gap-3 shrink-0 bg-white p-2 rounded-xl shadow-sm border border-gray-100">
                <div class="size-12 rounded-lg bg-orange-50 flex items-center justify-center text-orange-600">
                    <span class="material-symbols-outlined !text-2xl">assignment</span>
                </div>
                <div class="pr-4">
                    <p class="text-xs text-gray-500 font-medium">Total Naskah</p>
                    <p class="text-xl font-black text-gray-800"><?= count($data['manuskrip']) ?></p>
                </div>
            </div>
        </div>

        <?php Flasher::flash(); ?>

        <!-- Naskah Grid -->
        <?php if (empty($data['manuskrip'])): ?>
            <div class="bg-white rounded-3xl p-12 text-center shadow-sm border border-gray-100 flex flex-col items-center justify-center min-h-[400px]">
                <div class="size-24 bg-gray-50 rounded-full flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined text-gray-300 !text-5xl">task</span>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Tidak Ada Tugas Review</h3>
                <p class="text-gray-500 max-w-md mx-auto">Anda belum mendapatkan tugas peninjauan naskah dari Admin. Kami akan memberi tahu Anda jika ada manuskrip baru.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($data['manuskrip'] as $m): ?>
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow flex flex-col h-full group">
                        <div class="flex justify-between items-start mb-4">
                            <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-md text-xs font-bold"><?= htmlspecialchars($m['kategori']) ?></span>
                            <?php if ($m['status'] == 'Pending' || $m['status'] == 'Dalam Review'): ?>
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-bold flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span> Aktif
                                </span>
                            <?php elseif ($m['status'] == 'Perlu Revisi'): ?>
                                <span class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-xs font-bold">Menunggu Penulis</span>
                            <?php else: ?>
                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-bold">Selesai</span>
                            <?php endif; ?>
                        </div>
                        
                        <h3 class="font-bold text-lg text-gray-900 mb-2 line-clamp-2 group-hover:text-orange-600 transition-colors"><?= htmlspecialchars($m['judul']) ?></h3>
                        <p class="text-sm text-gray-500 mb-4 flex items-center gap-2">
                            <span class="material-symbols-outlined !text-[16px]">person</span> <?= htmlspecialchars($m['nama_penulis']) ?>
                        </p>
                        
                        <div class="mt-auto pt-4 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-xs text-gray-400"><?= date('d M Y', strtotime($m['created_at'])) ?></span>
                            <a href="<?= BASEURL ?>/reviewer/detail/<?= $m['id'] ?>" class="text-sm font-bold text-orange-600 hover:text-orange-700 flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                                Review Naskah <span class="material-symbols-outlined !text-[18px]">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</div>
