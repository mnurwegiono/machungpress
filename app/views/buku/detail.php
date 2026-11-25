<?php $b = $data['buku']; ?>
<div class="max-w-[1200px] mx-auto px-4 md:px-10 py-8 w-full">
    <!-- Breadcrumbs -->
    <div class="flex flex-wrap items-center gap-2 mb-8 text-sm text-[#616f89] dark:text-gray-400">
        <a class="hover:text-primary transition-colors" href="<?= BASEURL ?>">Home</a>
        <span>/</span>
        <a class="hover:text-primary transition-colors" href="<?= BASEURL ?>/buku">Katalog</a>
        <span>/</span>
        <span class="text-[#111318] dark:text-white font-medium"><?= htmlspecialchars($b['judul']) ?></span>
    </div>

    <!-- Hero / Product Details -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 mb-16">
        <!-- Left: Image -->
        <div class="lg:col-span-5 flex justify-center lg:justify-start">
            <div class="relative w-full max-w-[400px] aspect-[3/4] rounded-xl shadow-2xl overflow-hidden group bg-gray-200 dark:bg-gray-800">
                <img src="<?= $b['gambar'] ?>" alt="<?= htmlspecialchars($b['judul']) ?>" class="w-full h-full object-cover"/>
                <?php if ($b['is_open_access']): ?>
                    <div class="absolute top-3 right-3 bg-green-600/90 backdrop-blur-sm px-2 py-1 rounded text-xs font-bold text-white shadow-sm">
                        Open Access
                    </div>
                <?php elseif ($b['is_best_seller']): ?>
                    <div class="absolute top-3 right-3 bg-primary/90 backdrop-blur-sm px-2 py-1 rounded text-xs font-bold text-white shadow-sm">
                        Best Seller
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <!-- Right: Info -->
        <div class="lg:col-span-7 flex flex-col justify-center">
            <div class="flex flex-col gap-1 mb-6">
                <div class="flex items-center gap-2 mb-2">
                    <span class="bg-blue-100 dark:bg-blue-900/30 text-primary dark:text-blue-300 text-xs font-bold px-2.5 py-1 rounded uppercase tracking-wider"><?= htmlspecialchars($b['kategori']) ?></span>
                    <div class="flex text-yellow-500">
                        <span class="material-symbols-outlined text-[18px] fill">star</span>
                        <span class="material-symbols-outlined text-[18px] fill">star</span>
                        <span class="material-symbols-outlined text-[18px] fill">star</span>
                        <span class="material-symbols-outlined text-[18px] fill">star</span>
                        <span class="material-symbols-outlined text-[18px] fill">star_half</span>
                    </div>
                    <span class="text-xs text-gray-500 dark:text-gray-400">(4.8/5)</span>
                </div>
                <h1 class="text-[#111318] dark:text-white text-3xl md:text-4xl lg:text-5xl font-black leading-tight tracking-[-0.02em]">
                    <?= htmlspecialchars($b['judul']) ?>
                </h1>
                <div class="flex items-center gap-2 mt-2">
                    <span class="text-gray-500 dark:text-gray-400">Penulis:</span>
                    <span class="text-primary font-semibold"><?= htmlspecialchars($b['penulis']) ?></span>
                </div>
            </div>
            <div class="flex items-end gap-3 mb-8">
                <span class="text-3xl font-bold text-primary">
                    <?= $b['harga'] == 0 ? 'Gratis' : 'Rp ' . number_format($b['harga'], 0, ',', '.') ?>
                </span>
            </div>
            <p class="text-gray-600 dark:text-gray-300 text-base leading-relaxed mb-8 max-w-[600px]">
                <?= nl2br(htmlspecialchars($b['deskripsi'])) ?>
            </p>

            <!-- Quick Specs Preview -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8 pb-8 border-b border-gray-100 dark:border-gray-800">
                <div class="flex flex-col gap-1">
                    <span class="text-xs text-gray-500 uppercase font-semibold">Halaman</span>
                    <span class="font-medium text-[#111318] dark:text-white"><?= $b['halaman'] ? $b['halaman'] . ' Hal' : '-' ?></span>
                </div>
                <div class="flex flex-col gap-1">
                    <span class="text-xs text-gray-500 uppercase font-semibold">Tahun Terbit</span>
                    <span class="font-medium text-[#111318] dark:text-white"><?= $b['tanggal_terbit'] ? date('Y', strtotime($b['tanggal_terbit'])) : '-' ?></span>
                </div>
                <div class="flex flex-col gap-1">
                    <span class="text-xs text-gray-500 uppercase font-semibold">Penerbit</span>
                    <span class="font-medium text-[#111318] dark:text-white"><?= htmlspecialchars($b['penerbit']) ?></span>
                </div>
                <div class="flex flex-col gap-1">
                    <span class="text-xs text-gray-500 uppercase font-semibold">Stok Tersedia</span>
                    <span class="font-medium text-[#111318] dark:text-white"><?= (isset($b['is_preorder']) && $b['is_preorder']) ? 'Tdk Terbatas (PO)' : $b['stok'] . ' Pcs' ?></span>
                </div>
            </div>
            
            <?php if (isset($b['is_preorder']) && $b['is_preorder']): ?>
                <!-- Pre-Order Progress Bar -->
                <?php 
                    $target = $b['preorder_target'] ?: 1;
                    $current = $b['preorder_current'] ?: 0;
                    $percent = min(100, round(($current / $target) * 100));
                ?>
                <div class="bg-purple-50 dark:bg-purple-900/20 border border-purple-100 dark:border-purple-800 rounded-xl p-5 mb-8">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-purple-800 dark:text-purple-300 font-bold flex items-center gap-2">
                            <span class="material-symbols-outlined text-[20px]">rocket_launch</span>
                            Kampanye Pre-Order (POD)
                        </span>
                        <span class="text-sm font-bold text-purple-700 dark:text-purple-400"><?= $percent ?>% Tercapai</span>
                    </div>
                    <div class="w-full bg-purple-200 dark:bg-purple-900/50 rounded-full h-3 mb-2">
                        <div class="bg-gradient-to-r from-purple-500 to-fuchsia-600 h-3 rounded-full transition-all duration-1000" style="width: <?= $percent ?>%"></div>
                    </div>
                    <div class="flex justify-between text-xs text-purple-600 dark:text-purple-400">
                        <span>Terkumpul: <strong><?= $current ?></strong> Eksemplar</span>
                        <span>Target: <strong><?= $target ?></strong> Eksemplar</span>
                    </div>
                    <p class="text-xs text-purple-700/80 mt-3 pt-3 border-t border-purple-200/50">
                        *Buku ini menggunakan sistem Print-On-Demand. Anda membayar di muka, dan buku akan naik cetak jika target terpenuhi atau pada <?= $b['preorder_deadline'] ? date('d M Y', strtotime($b['preorder_deadline'])) : 'waktu yang ditentukan' ?>.
                    </p>
                </div>
            <?php endif; ?>

            <!-- Action form -->
            <form action="<?= BASEURL ?>/buku/tambah_keranjang/<?= $b['id'] ?>" method="POST" class="flex flex-wrap gap-4 items-center">
                        <?= Csrf::getInputField() ?>
                <?php if (isset($b['is_preorder']) && $b['is_preorder']): ?>
                    <div class="flex items-center border border-gray-300 dark:border-gray-700 rounded-lg h-12">
                        <button type="button" onclick="let input = document.getElementById('qty'); if(input.value > 1) input.value--;" class="px-3 text-gray-500 hover:text-primary">-</button>
                        <input id="qty" name="qty" type="number" value="1" min="1" max="999" class="w-12 text-center border-none bg-transparent focus:ring-0 text-[#111318] dark:text-white font-bold"/>
                        <button type="button" onclick="let input = document.getElementById('qty'); input.value++;" class="px-3 text-gray-500 hover:text-primary">+</button>
                    </div>
                    <button type="submit" class="flex-1 min-w-[160px] max-w-[240px] h-12 px-6 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-bold flex items-center justify-center gap-2 transition-all shadow-lg shadow-purple-500/20">
                        <span class="material-symbols-outlined">schedule</span>
                        Ikut Pre-Order (POD)
                    </button>
                <?php elseif ($b['harga'] > 0 && $b['stok'] > 0): ?>
                    <div class="flex items-center border border-gray-300 dark:border-gray-700 rounded-lg h-12">
                        <button type="button" onclick="let input = document.getElementById('qty'); if(input.value > 1) input.value--;" class="px-3 text-gray-500 hover:text-primary">-</button>
                        <input id="qty" name="qty" type="number" value="1" min="1" max="<?= $b['stok'] ?>" class="w-12 text-center border-none bg-transparent focus:ring-0 text-[#111318] dark:text-white font-bold"/>
                        <button type="button" onclick="let input = document.getElementById('qty'); if(input.value < <?= $b['stok'] ?>) input.value++;" class="px-3 text-gray-500 hover:text-primary">+</button>
                    </div>
                    <button type="submit" class="flex-1 min-w-[160px] max-w-[240px] h-12 px-6 bg-primary hover:bg-blue-700 text-white rounded-lg font-bold flex items-center justify-center gap-2 transition-all shadow-lg shadow-blue-500/20">
                        <span class="material-symbols-outlined">shopping_cart</span>
                        Tambah Keranjang
                    </button>
                <?php elseif ($b['harga'] == 0): ?>
                    <!-- Open Access: direct read -->
                <?php else: ?>
                    <button disabled class="flex-1 min-w-[160px] max-w-[240px] h-12 px-6 bg-gray-300 dark:bg-gray-800 text-gray-500 rounded-lg font-bold flex items-center justify-center gap-2 cursor-not-allowed">
                        Stok Habis
                    </button>
                <?php endif; ?>
                
                <button type="button" id="btn-wishlist" onclick="toggleWishlist(<?= $b['id'] ?>)" class="h-12 px-4 border <?= isset($data['in_wishlist']) && $data['in_wishlist'] ? 'border-red-500 text-red-500 bg-red-50 dark:bg-red-900/20' : 'border-gray-300 dark:border-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800' ?> rounded-lg font-bold flex items-center justify-center gap-2 transition-all">
                    <span class="material-symbols-outlined <?= isset($data['in_wishlist']) && $data['in_wishlist'] ? 'fill' : '' ?>">favorite</span>
                </button>
            </form>
            
            <script>
            function toggleWishlist(bookId) {
                fetch('<?= BASEURL ?>/buku/toggle_wishlist', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: 'book_id=' + bookId
                })
                .then(r => r.json())
                .then(data => {
                    if (data.status === 'added' || data.status === 'removed') {
                        window.location.reload();
                    } else {
                        alert(data.message);
                    }
                });
            }
            </script>

            <!-- E-Reader Buttons -->
            <div class="flex flex-wrap gap-3 mt-4">
                <?php if ($b['is_open_access'] || $data['has_purchased']): ?>
                    <a href="<?= BASEURL ?>/buku/baca/<?= $b['id'] ?>" class="h-12 px-6 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-bold flex items-center justify-center gap-2 transition-all shadow-lg shadow-emerald-500/20">
                        <span class="material-symbols-outlined">auto_stories</span>
                        Baca Sekarang
                    </a>
                <?php endif; ?>
                <?php if (!$b['is_open_access'] && !$data['has_purchased']): ?>
                    <a href="<?= BASEURL ?>/buku/baca/<?= $b['id'] ?>?preview=1" class="h-12 px-6 bg-amber-500 hover:bg-amber-600 text-white rounded-lg font-bold flex items-center justify-center gap-2 transition-all shadow-lg shadow-amber-500/20">
                        <span class="material-symbols-outlined">visibility</span>
                        Preview 3 Halaman
                    </a>
                <?php endif; ?>
            </div>
            <!-- Social Share Buttons -->
            <div class="mt-8 border-t border-gray-100 dark:border-gray-800 pt-6">
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider block mb-3">Bagikan Buku Ini:</span>
                <div class="flex items-center gap-3">
                    <?php
                    $shareUrl = urlencode((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]");
                    $shareText = urlencode("Baca buku bagus ini di Ma Chung Press: " . $b['judul']);
                    ?>
                    
                    <!-- WhatsApp -->
                    <a href="https://wa.me/?text=<?= $shareText ?>%20<?= $shareUrl ?>" target="_blank" class="w-10 h-10 rounded-full bg-[#25D366] text-white flex items-center justify-center hover:scale-110 transition-transform shadow-md" title="Bagikan ke WhatsApp">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    </a>
                    
                    <!-- Facebook -->
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $shareUrl ?>" target="_blank" class="w-10 h-10 rounded-full bg-[#1877F2] text-white flex items-center justify-center hover:scale-110 transition-transform shadow-md" title="Bagikan ke Facebook">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    
                    <!-- Twitter / X -->
                    <a href="https://twitter.com/intent/tweet?text=<?= $shareText ?>&url=<?= $shareUrl ?>" target="_blank" class="w-10 h-10 rounded-full bg-black text-white flex items-center justify-center hover:scale-110 transition-transform shadow-md" title="Bagikan ke X (Twitter)">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.005 4.15H5.059z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Details Tabs & Content -->
    <div class="w-full mb-16">
        <div class="border-b border-gray-200 dark:border-gray-800 mb-8">
            <div class="flex gap-8 overflow-x-auto no-scrollbar">
                <button class="pb-4 border-b-[3px] border-primary text-[#111318] dark:text-white font-bold text-sm md:text-base whitespace-nowrap">
                    Sinopsis & Informasi
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Main Text (Synopsis) -->
            <div class="lg:col-span-2">
                <div class="prose prose-blue dark:prose-invert max-w-none text-gray-700 dark:text-gray-300 leading-relaxed">
                    <p class="mb-4 font-bold text-lg text-[#111318] dark:text-white">Sinopsis:</p>
                    <p class="mb-4">
                        <?= nl2br(htmlspecialchars($b['deskripsi'])) ?>
                    </p>
                </div>
            </div>

            <!-- Sidebar Info (Specs & Author Preview) -->
            <div class="flex flex-col gap-8">
                <!-- Specs Card -->
                <div class="bg-white dark:bg-surface-dark border border-gray-100 dark:border-gray-800 rounded-xl p-6 shadow-sm">
                    <h3 class="text-lg font-bold text-[#111318] dark:text-white mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">menu_book</span>
                        Detail Publikasi
                    </h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between border-b border-gray-50 dark:border-gray-700 pb-2">
                            <span class="text-gray-500 dark:text-gray-400">ISBN</span>
                            <span class="font-medium text-[#111318] dark:text-white"><?= $b['isbn'] ? $b['isbn'] : '-' ?></span>
                        </div>
                        <div class="flex justify-between border-b border-gray-50 dark:border-gray-700 pb-2">
                            <span class="text-gray-500 dark:text-gray-400">Penerbit</span>
                            <span class="font-medium text-[#111318] dark:text-white"><?= htmlspecialchars($b['penerbit']) ?></span>
                        </div>
                        <div class="flex justify-between border-b border-gray-50 dark:border-gray-700 pb-2">
                            <span class="text-gray-500 dark:text-gray-400">Tanggal Terbit</span>
                            <span class="font-medium text-[#111318] dark:text-white"><?= $b['tanggal_terbit'] ? date('d F Y', strtotime($b['tanggal_terbit'])) : '-' ?></span>
                        </div>
                        <div class="flex justify-between border-b border-gray-50 dark:border-gray-700 pb-2">
                            <span class="text-gray-500 dark:text-gray-400">Kategori</span>
                            <span class="font-medium text-[#111318] dark:text-white"><?= htmlspecialchars($b['kategori']) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Author Card -->
                <div class="bg-white dark:bg-surface-dark border border-gray-100 dark:border-gray-800 rounded-xl p-6 shadow-sm">
                    <h3 class="text-lg font-bold text-[#111318] dark:text-white mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">person</span>
                        Tentang Penulis
                    </h3>
                    <div class="flex items-start gap-4">
                        <div class="size-12 rounded-full bg-gray-200 flex-shrink-0 bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuD64HE1RAQkHcRu5kYzck67RV08z7JY7ovjrF8YMoYfYZPaxrY0SUBvBLq56dZRz50CJyasr4yzxb7thyDgcoGoNbf_3gdBVUTmKuuSabIQQF33IxsQMiNneIWb_WnV2RvsX4CT_Q9fQsl0CBSFqKpUumNdtWDVnZr1CGnLZVuP5588q2ItXlu_RLzHHdjDrLRgjbvO4ZMvZg2Sum81xBet1fl9hFRmK4_Ia5jUAZHC01hiMeO-iJHX-aAi_Gihkn_ouY0Rd5fRM7E7');"></div>
                        <div>
                            <h4 class="font-bold text-[#111318] dark:text-white"><?= htmlspecialchars($b['penulis']) ?></h4>
                            <p class="text-xs text-primary font-medium mb-2">Penulis Utama Ma Chung Press</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400 leading-snug">
                                Peneliti aktif Universitas Ma Chung dengan dedikasi tinggi pada penyebaran ilmu pengetahuan dan literatur akademik bermutu.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    
    <!-- Reviews Section -->
    <div class="mt-16 pt-16 border-t border-gray-100 dark:border-gray-800">
        <h2 class="text-2xl font-black text-[#111318] dark:text-white mb-8 flex items-center gap-3">
            <span class="material-symbols-outlined text-primary text-3xl">reviews</span>
            Ulasan Pembaca
        </h2>
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            <div class="lg:col-span-4">
                <div class="bg-gray-50 dark:bg-gray-800/50 rounded-2xl p-8 text-center flex flex-col items-center">
                    <span class="text-5xl font-black text-[#111318] dark:text-white mb-2"><?= $data['avg_rating']['rating'] ?></span>
                    <div class="flex text-yellow-500 mb-2 text-2xl">
                        <?php 
                        $rating = floor($data['avg_rating']['rating']);
                        for($i=1; $i<=5; $i++) {
                            echo '<span class="material-symbols-outlined ' . ($i <= $rating ? 'fill' : '') . '">star</span>';
                        }
                        ?>
                    </div>
                    <span class="text-gray-500 dark:text-gray-400">Dari <?= $data['avg_rating']['count'] ?> ulasan</span>
                </div>
                
                <?php if ($data['has_received']): ?>
                <div class="mt-8 bg-white dark:bg-surface-dark border border-gray-100 dark:border-gray-800 rounded-xl p-6 shadow-sm">
                    <h3 class="font-bold text-lg mb-4">Tulis Ulasan</h3>
                    <form action="<?= BASEURL ?>/buku/submit_review" method="POST" class="flex flex-col gap-4">
                        <?= Csrf::getInputField() ?>
                        <input type="hidden" name="book_id" value="<?= $b['id'] ?>">
                        <div>
                            <label class="block text-sm text-gray-600 dark:text-gray-400 mb-2">Rating</label>
                            <select name="rating" required class="w-full h-12 px-4 rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent text-[#111318] dark:text-white focus:ring-primary focus:border-primary">
                                <option value="5" class="text-black">5 - Sangat Bagus</option>
                                <option value="4" class="text-black">4 - Bagus</option>
                                <option value="3" class="text-black">3 - Cukup</option>
                                <option value="2" class="text-black">2 - Kurang</option>
                                <option value="1" class="text-black">1 - Sangat Kurang</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 dark:text-gray-400 mb-2">Ulasan</label>
                            <textarea name="comment" required rows="4" class="w-full p-4 rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent text-[#111318] dark:text-white focus:ring-primary focus:border-primary resize-none" placeholder="Ceritakan pengalaman Anda membaca buku ini..."></textarea>
                        </div>
                        <button type="submit" class="h-12 w-full bg-primary hover:bg-blue-700 text-white rounded-lg font-bold transition-colors">
                            Kirim Ulasan
                        </button>
                    </form>
                </div>
                <?php elseif(isset($_SESSION['user_id'])): ?>
                <div class="mt-8 p-4 bg-blue-50 dark:bg-blue-900/20 text-primary dark:text-blue-300 rounded-lg text-sm">
                    Anda hanya bisa memberikan ulasan setelah pesanan buku ini berstatus Selesai (diterima).
                </div>
                <?php else: ?>
                <div class="mt-8 p-4 bg-gray-50 dark:bg-gray-800 text-gray-600 dark:text-gray-400 rounded-lg text-sm">
                    Silakan <a href="<?= BASEURL ?>/user/login" class="text-primary hover:underline font-bold">login</a> untuk memberikan ulasan.
                </div>
                <?php endif; ?>
            </div>
            
            <div class="lg:col-span-8 flex flex-col gap-6">
                <?php if (empty($data['reviews'])): ?>
                    <div class="text-center py-12 text-gray-500">
                        <span class="material-symbols-outlined text-4xl mb-2 opacity-50">speaker_notes_off</span>
                        <p>Belum ada ulasan untuk buku ini.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($data['reviews'] as $review): ?>
                    <div class="bg-white dark:bg-surface-dark p-6 rounded-xl border border-gray-100 dark:border-gray-800 shadow-sm flex gap-4">
                        <div class="w-12 h-12 rounded-full bg-gray-200 flex-shrink-0 overflow-hidden">
                            <img src="<?= $review['foto'] && strpos($review['foto'], 'http') !== false ? $review['foto'] : BASEURL . '/public/uploads/' . $review['foto'] ?>" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <h4 class="font-bold text-[#111318] dark:text-white"><?= htmlspecialchars($review['nama']) ?></h4>
                                    <span class="text-xs text-gray-500"><?= date('d F Y', strtotime($review['created_at'])) ?></span>
                                </div>
                                <div class="flex text-yellow-500 text-sm">
                                    <?php for($i=1; $i<=5; $i++): ?>
                                        <span class="material-symbols-outlined <?= ($i <= $review['rating'] ? 'fill' : '') ?>">star</span>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <p class="text-gray-700 dark:text-gray-300 text-sm leading-relaxed">
                                <?= nl2br(htmlspecialchars($review['comment'])) ?>
                            </p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Related Books -->
    <?php if (!empty($data['rekomendasi'])): ?>
    <div class="mt-16 pt-16 border-t border-gray-100 dark:border-gray-800">
        <h2 class="text-2xl font-black text-[#111318] dark:text-white mb-8 flex items-center gap-3">
            <span class="material-symbols-outlined text-primary text-3xl">auto_awesome</span>
            Buku Terkait
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <?php foreach ($data['rekomendasi'] as $rb): ?>
            <a href="<?= BASEURL ?>/buku/detail/<?= $rb['id'] ?>" class="group flex flex-col bg-white dark:bg-[#1a2130] border border-gray-100 dark:border-gray-800 rounded-xl overflow-hidden hover:shadow-lg transition-all h-full">
                <div class="relative w-full aspect-[3/4] overflow-hidden bg-gray-100 dark:bg-gray-800">
                    <img alt="<?= htmlspecialchars($rb['judul']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= $rb['gambar'] ?>"/>
                </div>
                <div class="p-4 flex flex-col flex-1">
                    <h3 class="text-sm font-bold text-[#111318] dark:text-white leading-tight line-clamp-2 group-hover:text-primary transition-colors mb-1"><?= htmlspecialchars($rb['judul']) ?></h3>
                    <p class="text-xs text-gray-500 font-medium mb-2"><?= htmlspecialchars($rb['penulis']) ?></p>
                    <span class="mt-auto text-sm font-bold <?= $rb['harga'] == 0 ? 'text-green-600' : 'text-primary' ?>">
                        <?= $rb['harga'] == 0 ? 'Gratis' : 'Rp ' . number_format($rb['harga'], 0, ',', '.') ?>
                    </span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
