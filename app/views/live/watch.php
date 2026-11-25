<?php $e = $data['event']; ?>
<div class="bg-[#0f172a] min-h-screen pt-4 pb-12">
    <div class="max-w-[1400px] mx-auto px-4">
        
        <!-- Breadcrumb -->
        <div class="mb-4 text-gray-400 text-sm flex items-center gap-2">
            <a href="<?= BASEURL ?>/live" class="hover:text-white transition-colors">Katalog Live</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span class="text-white"><?= htmlspecialchars($e['judul']) ?></span>
        </div>
        
        <div class="flex flex-col lg:flex-row gap-6">
            <!-- Video Area (70%) -->
            <div class="lg:w-2/3 xl:w-3/4 flex flex-col">
                <div class="bg-black rounded-xl overflow-hidden aspect-video shadow-2xl relative border border-gray-800">
                    <?php if($e['video_url']): ?>
                        <iframe class="w-full h-full" src="<?= $e['video_url'] ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    <?php else: ?>
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-gray-500">
                            <span class="material-symbols-outlined text-6xl mb-4">videocam_off</span>
                            <p>Siaran belum dimulai atau tautan video belum tersedia.</p>
                        </div>
                    <?php endif; ?>
                    
                    <?php if($e['status'] == 'Live'): ?>
                        <div class="absolute top-4 left-4 bg-red-600 text-white text-xs font-bold px-3 py-1 rounded shadow flex items-center gap-2 animate-pulse">
                            <span class="w-2 h-2 rounded-full bg-white"></span> LIVE
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="mt-6 flex flex-col">
                    <h1 class="text-2xl md:text-3xl font-bold text-white mb-2"><?= htmlspecialchars($e['judul']) ?></h1>
                    <div class="flex items-center gap-4 text-sm text-gray-400 mb-6 pb-6 border-b border-gray-800">
                        <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">calendar_month</span> <?= date('d M Y', strtotime($e['tanggal_mulai'])) ?></span>
                        <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">schedule</span> <?= date('H:i', strtotime($e['waktu_mulai'])) ?> WIB</span>
                        <span class="bg-gray-800 px-2 py-1 rounded text-gray-300"><?= $e['tipe_event'] ?></span>
                    </div>
                    
                    <div class="prose prose-invert max-w-none text-gray-300">
                        <p><?= nl2br(htmlspecialchars($e['deskripsi'])) ?></p>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar: Buy Book Area (30%) -->
            <div class="lg:w-1/3 xl:w-1/4">
                <?php if($e['related_book_id']): ?>
                    <div class="bg-[#1e293b] rounded-xl border border-gray-700 overflow-hidden sticky top-6 shadow-2xl">
                        <div class="p-4 bg-gradient-to-r from-blue-900 to-[#1e293b] border-b border-gray-700">
                            <h3 class="font-bold text-white flex items-center gap-2">
                                <span class="material-symbols-outlined text-yellow-400">star</span> 
                                Buku yang Dibahas
                            </h3>
                        </div>
                        
                        <div class="p-5 flex flex-col items-center">
                            <a href="<?= BASEURL ?>/buku/detail/<?= $e['related_book_id'] ?>" target="_blank" class="block w-full text-center">
                                <img src="<?= $e['book_gambar'] ?>" class="w-3/5 mx-auto rounded shadow-lg mb-4 hover:scale-105 transition-transform">
                            </a>
                            
                            <h4 class="text-white font-bold text-lg text-center mb-1 leading-snug"><?= htmlspecialchars($e['book_judul']) ?></h4>
                            <p class="text-gray-400 text-sm mb-4 text-center">Oleh <?= htmlspecialchars($e['book_penulis']) ?></p>
                            
                            <div class="w-full mb-5 pb-5 border-b border-gray-700 text-center">
                                <span class="text-2xl font-bold text-white">Rp <?= number_format($e['book_harga'], 0, ',', '.') ?></span>
                            </div>
                            
                            <?php if ($e['is_preorder']): ?>
                                <div class="w-full bg-purple-900/40 rounded-lg p-3 mb-4 border border-purple-800">
                                    <div class="flex justify-between text-xs text-purple-300 mb-1">
                                        <span>Target: <?= $e['preorder_target'] ?></span>
                                        <span>Terkumpul: <?= $e['preorder_current'] ?></span>
                                    </div>
                                    <div class="w-full bg-gray-800 rounded-full h-2 mb-2">
                                        <?php $pct = min(100, round(($e['preorder_current'] / max(1,$e['preorder_target']))*100)); ?>
                                        <div class="bg-purple-500 h-2 rounded-full" style="width: <?= $pct ?>%"></div>
                                    </div>
                                    <p class="text-[10px] text-purple-400 text-center">Sistem Print-on-Demand</p>
                                </div>
                            <?php endif; ?>
                            
                            <form action="<?= BASEURL ?>/buku/tambah_keranjang/<?= $e['related_book_id'] ?>" method="POST" class="w-full">
                                <?= Csrf::getInputField() ?>
                                <input type="hidden" name="qty" value="1">
                                <?php if ($e['is_preorder']): ?>
                                    <button type="submit" class="w-full bg-purple-600 hover:bg-purple-500 text-white font-bold py-3 px-4 rounded-lg flex justify-center items-center gap-2 transition-colors">
                                        <span class="material-symbols-outlined">schedule</span> Ikut Pre-Order
                                    </button>
                                <?php elseif ($e['book_harga'] > 0 && $e['stok'] > 0): ?>
                                    <button type="submit" class="w-full bg-primary hover:bg-blue-600 text-white font-bold py-3 px-4 rounded-lg flex justify-center items-center gap-2 transition-colors">
                                        <span class="material-symbols-outlined">shopping_cart</span> Beli Sekarang
                                    </button>
                                <?php else: ?>
                                    <button disabled type="button" class="w-full bg-gray-700 text-gray-400 font-bold py-3 px-4 rounded-lg flex justify-center items-center gap-2 cursor-not-allowed">
                                        Stok Habis / Gratis
                                    </button>
                                <?php endif; ?>
                            </form>
                            
                            <p class="text-xs text-gray-500 text-center mt-3">*Beli langsung tanpa harus meninggalkan siaran Live.</p>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="bg-[#1e293b] rounded-xl border border-gray-700 p-6 text-center">
                        <span class="material-symbols-outlined text-4xl text-gray-500 mb-2">auto_stories</span>
                        <p class="text-gray-400 text-sm">Tidak ada buku spesifik yang tertaut dengan acara ini.</p>
                    </div>
                <?php endif; ?>
            </div>
            
        </div>
    </div>
</div>
