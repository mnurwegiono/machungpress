<div class="max-w-[1200px] mx-auto px-4 md:px-10 py-8 w-full">
    <!-- Breadcrumbs -->
    <div class="flex items-center gap-2 mb-6 text-sm text-[#616f89] dark:text-gray-400">
        <a href="<?= BASEURL ?>" class="hover:text-primary transition-colors">Home</a>
        <span>/</span>
        <span class="text-[#111318] dark:text-white font-medium">Katalog</span>
    </div>

    <!-- Title and Search Banner -->
    <div class="mb-8">
        <?php if (isset($data['is_ebook_mode']) && $data['is_ebook_mode']): ?>
            <h1 class="text-3xl font-black text-[#111318] dark:text-white mb-2">Koleksi E-Book</h1>
            <p class="text-gray-500 dark:text-gray-400">Jelajahi dan baca koleksi E-Book digital yang tersedia di platform kami.</p>
        <?php else: ?>
            <h1 class="text-3xl font-black text-[#111318] dark:text-white mb-2">Katalog Buku Ma Chung Press</h1>
            <p class="text-gray-500 dark:text-gray-400">Temukan buku ajar, monograf, dan karya ilmiah terbaik dari dosen dan peneliti Universitas Ma Chung.</p>
        <?php endif; ?>
    </div>

    <!-- Content Area: Sidebar + Grid -->
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Sidebar Filters -->
        <aside class="w-full lg:w-64 flex-shrink-0 flex flex-col gap-6">
            <!-- Categories -->
            <div class="bg-white dark:bg-[#1a2130] p-5 rounded-xl border border-gray-100 dark:border-gray-800 shadow-sm">
                <div class="flex items-center gap-2 mb-4 text-[#111318] dark:text-white">
                    <span class="material-symbols-outlined text-[20px]">category</span>
                    <h3 class="font-bold text-lg">Kategori</h3>
                </div>
                <div class="flex flex-col gap-2">
                    <?php 
                        $bukuPath = isset($data['is_ebook_mode']) && $data['is_ebook_mode'] ? '/buku/ebook' : '/buku';
                        $searchQuery = isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : '';
                        $sortQuery = isset($_GET['sort']) ? '&sort=' . urlencode($_GET['sort']) : '';
                        $priceQuery = '';
                        if (isset($_GET['min_price'])) $priceQuery .= '&min_price=' . urlencode($_GET['min_price']);
                        if (isset($_GET['max_price'])) $priceQuery .= '&max_price=' . urlencode($_GET['max_price']);
                    ?>
                    <a href="<?= BASEURL ?><?= $bukuPath ?>?<?= ltrim($searchQuery . $sortQuery . $priceQuery, '&') ?>" 
                       class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition-all <?= ($data['active_category'] == 'Semua Kategori') ? 'bg-primary text-white font-bold' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' ?>">
                        <span>Semua Kategori</span>
                    </a>
                    <?php foreach ($data['kategori'] as $k): ?>
                        <a href="<?= BASEURL ?><?= $bukuPath ?>?category=<?= urlencode($k['kategori']) ?><?= $searchQuery ?><?= $sortQuery ?><?= $priceQuery ?>" 
                           class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition-all <?= ($data['active_category'] == $k['kategori']) ? 'bg-primary text-white font-bold' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' ?>">
                            <span><?= htmlspecialchars($k['kategori']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Price Filter -->
            <div class="bg-white dark:bg-[#1a2130] p-5 rounded-xl border border-gray-100 dark:border-gray-800 shadow-sm">
                <div class="flex items-center gap-2 mb-4 text-[#111318] dark:text-white">
                    <span class="material-symbols-outlined text-[20px]">payments</span>
                    <h3 class="font-bold text-lg">Rentang Harga</h3>
                </div>
                <form action="<?= BASEURL ?><?= $bukuPath ?>" method="GET" class="flex flex-col gap-3">
                    <?php if (isset($_GET['search'])): ?>
                        <input type="hidden" name="search" value="<?= htmlspecialchars($_GET['search']) ?>">
                    <?php endif; ?>
                    <?php if (isset($_GET['category'])): ?>
                        <input type="hidden" name="category" value="<?= htmlspecialchars($_GET['category']) ?>">
                    <?php endif; ?>
                    <?php if (isset($_GET['sort'])): ?>
                        <input type="hidden" name="sort" value="<?= htmlspecialchars($_GET['sort']) ?>">
                    <?php endif; ?>
                    
                    <div>
                        <label class="text-xs font-semibold text-gray-500 mb-1 block">Minimal (Rp)</label>
                        <input type="number" name="min_price" value="<?= isset($_GET['min_price']) ? htmlspecialchars($_GET['min_price']) : '' ?>" class="form-input w-full rounded-md border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-sm focus:border-primary focus:ring-primary py-1.5 px-2" placeholder="0">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-500 mb-1 block">Maksimal (Rp)</label>
                        <input type="number" name="max_price" value="<?= isset($_GET['max_price']) ? htmlspecialchars($_GET['max_price']) : '' ?>" class="form-input w-full rounded-md border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-sm focus:border-primary focus:ring-primary py-1.5 px-2" placeholder="1000000">
                    </div>
                    <button type="submit" class="w-full bg-gray-800 dark:bg-gray-700 hover:bg-gray-900 dark:hover:bg-gray-600 text-white font-medium rounded-md py-1.5 mt-2 transition-colors text-sm">Terapkan</button>
                </form>
            </div>
        </aside>

        <!-- Book Grid -->
        <div class="flex-1 flex flex-col gap-6">
            <!-- Sorting & Results Count -->
            <div class="flex flex-wrap items-center justify-between gap-4 pb-2 border-b border-gray-100 dark:border-gray-800">
                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">
                    Menampilkan <span class="text-[#111318] dark:text-white font-bold"><?= count($data['buku']) ?></span> buku
                    <?php if (isset($_GET['search']) && $_GET['search'] !== ''): ?>
                        untuk pencarian "<span class="text-primary font-bold"><?= htmlspecialchars($_GET['search']) ?></span>"
                    <?php endif; ?>
                </p>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-500 font-semibold uppercase tracking-wider">Urutkan:</span>
                    <select onchange="changeSort(this.value)" class="form-select text-xs rounded-lg border-gray-250 dark:border-gray-700 bg-white dark:bg-gray-800 text-[#111318] dark:text-white focus:ring-primary focus:border-primary py-1 px-2.5">
                        <option value="terbaru" <?= $data['active_sort'] === 'terbaru' ? 'selected' : '' ?>>Terbaru</option>
                        <option value="termahal" <?= $data['active_sort'] === 'termahal' ? 'selected' : '' ?>>Harga Termahal</option>
                        <option value="termurah" <?= $data['active_sort'] === 'termurah' ? 'selected' : '' ?>>Harga Termurah</option>
                        <option value="az" <?= $data['active_sort'] === 'az' ? 'selected' : '' ?>>Judul A-Z</option>
                    </select>
                </div>
            </div>

            <?php if (empty($data['buku'])): ?>
                <div class="bg-white dark:bg-[#1a2130] rounded-xl p-12 text-center border border-gray-100 dark:border-gray-800 shadow-sm">
                    <span class="material-symbols-outlined !text-6xl text-gray-300 mb-4">search_off</span>
                    <h3 class="text-lg font-bold text-[#111318] dark:text-white mb-2">Buku Tidak Ditemukan</h3>
                    <p class="text-gray-500 dark:text-gray-400 max-w-md mx-auto">Maaf, kami tidak dapat menemukan buku yang Anda cari. Coba ubah kata kunci atau pilih kategori lain.</p>
                </div>
            <?php else: ?>
                <!-- Grid Container -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($data['buku'] as $b): ?>
                        <div class="group flex flex-col bg-white dark:bg-[#1a2130] border border-gray-100 dark:border-gray-800 rounded-xl overflow-hidden hover:shadow-lg hover:-translate-y-1 transition-all duration-300 h-full">
                            <div class="relative w-full aspect-[3/4] overflow-hidden bg-gray-100 dark:bg-gray-800">
                                <img alt="<?= htmlspecialchars($b['judul']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= $b['gambar'] ?>"/>
                                <?php if (isset($b['is_preorder']) && $b['is_preorder']): ?>
                                    <div class="absolute top-3 right-3 bg-purple-600/90 backdrop-blur-sm px-2 py-1 rounded text-xs font-bold text-white shadow-sm flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[12px]">schedule</span>
                                        Pre-Order
                                    </div>
                                <?php elseif ($b['is_open_access']): ?>
                                    <div class="absolute top-3 right-3 bg-green-600/90 backdrop-blur-sm px-2 py-1 rounded text-xs font-bold text-white shadow-sm">
                                        Open Access
                                    </div>
                                <?php elseif ($b['is_best_seller']): ?>
                                    <div class="absolute top-3 right-3 bg-primary/90 backdrop-blur-sm px-2 py-1 rounded text-xs font-bold text-white shadow-sm">
                                        Best Seller
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="p-5 flex flex-col flex-1 gap-3">
                                <div class="flex flex-col gap-1">
                                    <h3 class="text-lg font-bold text-[#111318] dark:text-white leading-snug line-clamp-2 group-hover:text-primary transition-colors"><?= htmlspecialchars($b['judul']) ?></h3>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 font-medium"><?= htmlspecialchars($b['penulis']) ?></p>
                                </div>
                                <div class="mt-auto pt-3 border-t border-gray-100 dark:border-gray-800 flex items-center justify-between">
                                    <span class="text-sm font-bold <?= $b['harga'] == 0 ? 'text-green-600 dark:text-green-400' : 'text-[#111318] dark:text-white' ?>">
                                        <?= $b['harga'] == 0 ? 'Gratis (PDF)' : 'Rp ' . number_format($b['harga'], 0, ',', '.') ?>
                                    </span>
                                    <a href="<?= BASEURL ?>/buku/detail/<?= $b['id'] ?>" class="text-primary hover:bg-primary/10 rounded-full p-2 transition-colors" title="Lihat Detail">
                                        <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if (isset($data['total_pages']) && $data['total_pages'] > 1): ?>
                    <div class="mt-8 flex justify-center">
                        <nav class="flex items-center gap-1">
                            <?php 
                                $queryParams = $_GET;
                                unset($queryParams['url']); // Remove the url parameter used by routing
                                $buildUrl = function($p) use ($queryParams, $bukuPath) {
                                    $queryParams['page'] = $p;
                                    return BASEURL . $bukuPath . '?' . http_build_query($queryParams);
                                };
                            ?>
                            
                            <!-- Prev Button -->
                            <?php if ($data['current_page'] > 1): ?>
                                <a href="<?= $buildUrl($data['current_page'] - 1) ?>" class="px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <span class="material-symbols-outlined !text-[20px] align-middle">chevron_left</span>
                                </a>
                            <?php endif; ?>

                            <!-- Page Numbers -->
                            <?php for ($i = 1; $i <= $data['total_pages']; $i++): ?>
                                <?php if ($i == $data['current_page']): ?>
                                    <span class="px-4 py-2 rounded-lg bg-primary text-white font-bold shadow-sm"><?= $i ?></span>
                                <?php else: ?>
                                    <a href="<?= $buildUrl($i) ?>" class="px-4 py-2 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 font-medium transition-colors"><?= $i ?></a>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <!-- Next Button -->
                            <?php if ($data['current_page'] < $data['total_pages']): ?>
                                <a href="<?= $buildUrl($data['current_page'] + 1) ?>" class="px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <span class="material-symbols-outlined !text-[20px] align-middle">chevron_right</span>
                                </a>
                            <?php endif; ?>
                        </nav>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function changeSort(val) {
        const urlParams = new URLSearchParams(window.location.search);
        urlParams.set('sort', val);
        window.location.search = urlParams.toString();
    }
</script>
