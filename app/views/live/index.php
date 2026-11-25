<div class="bg-[#f4f6f9] min-h-screen py-12">
    <div class="max-w-[1240px] mx-auto px-4">
        
        <!-- Header Section -->
        <div class="mb-10 text-center">
            <span class="inline-block px-4 py-1.5 bg-red-100 text-red-600 rounded-full text-xs font-bold tracking-widest mb-4 flex items-center justify-center gap-2 max-w-[200px] mx-auto">
                <span class="w-2 h-2 rounded-full bg-red-600 animate-pulse"></span>
                MA CHUNG PRESS LIVE
            </span>
            <h1 class="text-3xl md:text-5xl font-black text-[#1a2a3a] font-serif mb-4">Panggung Diskusi & Peluncuran</h1>
            <p class="text-gray-500 max-w-2xl mx-auto text-lg">Saksikan acara bedah buku interaktif dan dapatkan penawaran eksklusif (seperti diskon spesial & Pre-Order prioritas) selama siaran berlangsung.</p>
        </div>
        
        <?php if(empty($data['events'])): ?>
            <div class="bg-white rounded-2xl p-12 text-center shadow-sm">
                <span class="material-symbols-outlined text-6xl text-gray-300 mb-4">event_busy</span>
                <h3 class="text-xl font-bold text-[#1a2a3a] mb-2">Belum Ada Jadwal</h3>
                <p class="text-gray-500">Saat ini tidak ada acara bedah buku atau live streaming yang dijadwalkan.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <?php foreach($data['events'] as $e): ?>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden group hover:shadow-xl transition-all duration-300 flex flex-col h-full">
                        <!-- Card Banner -->
                        <div class="relative h-48 bg-gradient-to-r from-blue-900 to-[#0f172a] overflow-hidden">
                            <?php if($e['status'] == 'Live'): ?>
                                <div class="absolute top-4 left-4 bg-red-600 text-white text-xs font-bold px-3 py-1.5 rounded-full flex items-center gap-2 z-20 shadow-lg animate-pulse">
                                    <span class="material-symbols-outlined text-[14px]">sensors</span> LIVE NOW
                                </div>
                            <?php elseif($e['status'] == 'Upcoming'): ?>
                                <div class="absolute top-4 left-4 bg-blue-600 text-white text-xs font-bold px-3 py-1.5 rounded-full flex items-center gap-2 z-20 shadow-lg">
                                    <span class="material-symbols-outlined text-[14px]">event</span> UPCOMING
                                </div>
                            <?php else: ?>
                                <div class="absolute top-4 left-4 bg-gray-500 text-white text-xs font-bold px-3 py-1.5 rounded-full flex items-center gap-2 z-20 shadow-lg">
                                    <span class="material-symbols-outlined text-[14px]">history</span> ENDED
                                </div>
                            <?php endif; ?>
                            
                            <!-- Book shadow background -->
                            <?php if($e['book_gambar']): ?>
                                <img src="<?= $e['book_gambar'] ?>" class="absolute right-0 bottom-[-20px] w-40 object-cover opacity-30 transform rotate-12 group-hover:scale-110 transition-transform duration-700 blur-[2px]">
                                <img src="<?= $e['book_gambar'] ?>" class="absolute right-8 bottom-[-10px] w-32 object-cover shadow-2xl z-10 transform group-hover:-translate-y-2 group-hover:rotate-6 transition-all duration-500">
                            <?php endif; ?>
                        </div>
                        
                        <!-- Card Content -->
                        <div class="p-6 flex flex-col flex-1">
                            <div class="flex items-center gap-2 text-sm text-gray-500 mb-3">
                                <span class="material-symbols-outlined text-[16px] text-primary">calendar_month</span>
                                <strong><?= date('d M Y', strtotime($e['tanggal_mulai'])) ?></strong>
                                <span>&bull;</span>
                                <span class="material-symbols-outlined text-[16px] text-primary">schedule</span>
                                <strong><?= date('H:i', strtotime($e['waktu_mulai'])) ?> WIB</strong>
                            </div>
                            
                            <h3 class="text-xl font-bold text-[#1a2a3a] mb-2 leading-snug"><?= htmlspecialchars($e['judul']) ?></h3>
                            <p class="text-gray-500 text-sm line-clamp-2 mb-6"><?= htmlspecialchars($e['deskripsi']) ?></p>
                            
                            <div class="mt-auto">
                                <a href="<?= BASEURL ?>/live/watch/<?= $e['id'] ?>" class="block w-full text-center py-3 rounded-lg font-bold transition-colors <?= $e['status'] == 'Live' ? 'bg-red-600 hover:bg-red-700 text-white shadow-lg shadow-red-500/30 animate-pulse' : 'bg-gray-100 hover:bg-gray-200 text-[#1a2a3a]' ?>">
                                    <?= $e['status'] == 'Live' ? 'Tonton Sekarang' : 'Lihat Detail Acara' ?>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
