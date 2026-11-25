<div class="max-w-[1200px] mx-auto px-4 md:px-10 py-12 w-full">
    <div class="flex flex-col md:flex-row gap-8">
        <!-- Sidebar -->
        <div class="w-full md:w-64 flex-shrink-0">
            <div class="bg-white dark:bg-surface-dark border border-gray-100 dark:border-gray-800 rounded-xl p-6 shadow-sm sticky top-24">
                <div class="flex flex-col items-center mb-6 pb-6 border-b border-gray-100 dark:border-gray-800">
                    <div class="w-20 h-20 rounded-full overflow-hidden bg-gray-200 mb-3">
                        <img src="<?= $data['user']['foto'] && strpos($data['user']['foto'], 'http') !== false ? $data['user']['foto'] : BASEURL . '/public/uploads/' . $data['user']['foto'] ?>" class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-bold text-[#111318] dark:text-white text-lg text-center"><?= htmlspecialchars($data['user']['nama']) ?></h3>
                    <span class="text-sm text-gray-500"><?= htmlspecialchars($data['user']['email']) ?></span>
                </div>
                
                <nav class="flex flex-col gap-2">
                    <a href="<?= BASEURL ?>/user/profil" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-600 dark:text-gray-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:text-primary transition-colors">
                        <span class="material-symbols-outlined">person</span>
                        Profil Saya
                    </a>
                    <a href="<?= BASEURL ?>/user/pesanan" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-600 dark:text-gray-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:text-primary transition-colors">
                        <span class="material-symbols-outlined">shopping_bag</span>
                        Pesanan
                    </a>
                    <a href="<?= BASEURL ?>/user/wishlist" class="flex items-center gap-3 px-4 py-3 rounded-lg bg-blue-50 dark:bg-blue-900/20 text-primary font-bold transition-colors">
                        <span class="material-symbols-outlined fill">favorite</span>
                        Wishlist
                    </a>
                    <?php if ($data['user']['role'] === 'admin'): ?>
                    <a href="<?= BASEURL ?>/admin" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-600 dark:text-gray-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:text-primary transition-colors">
                        <span class="material-symbols-outlined">admin_panel_settings</span>
                        Dasbor Admin
                    </a>
                    <?php endif; ?>
                    <a href="<?= BASEURL ?>/user/logout" class="flex items-center gap-3 px-4 py-3 rounded-lg text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors mt-4">
                        <span class="material-symbols-outlined">logout</span>
                        Keluar
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1">
            <h1 class="text-2xl font-black text-[#111318] dark:text-white mb-6">Wishlist Saya</h1>
            
            <?php if (empty($data['wishlist'])): ?>
                <div class="bg-white dark:bg-surface-dark border border-gray-100 dark:border-gray-800 rounded-xl p-12 text-center shadow-sm">
                    <span class="material-symbols-outlined text-6xl text-gray-300 dark:text-gray-600 mb-4">favorite_border</span>
                    <h3 class="text-xl font-bold text-[#111318] dark:text-white mb-2">Wishlist Anda kosong</h3>
                    <p class="text-gray-500 mb-6">Anda belum menambahkan buku apa pun ke wishlist Anda.</p>
                    <a href="<?= BASEURL ?>/buku" class="inline-block px-6 py-3 bg-primary text-white font-bold rounded-lg hover:bg-blue-700 transition-colors">
                        Jelajahi Buku
                    </a>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($data['wishlist'] as $b): ?>
                    <div class="bg-white dark:bg-surface-dark border border-gray-100 dark:border-gray-800 rounded-xl overflow-hidden shadow-sm group">
                        <a href="<?= BASEURL ?>/buku/detail/<?= $b['book_id'] ?>" class="block relative aspect-[3/4] bg-gray-100 dark:bg-gray-800 overflow-hidden">
                            <img src="<?= $b['gambar'] ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </a>
                        <div class="p-4">
                            <h3 class="font-bold text-[#111318] dark:text-white mb-1 line-clamp-2">
                                <a href="<?= BASEURL ?>/buku/detail/<?= $b['book_id'] ?>" class="hover:text-primary transition-colors"><?= htmlspecialchars($b['judul']) ?></a>
                            </h3>
                            <p class="text-sm text-gray-500 mb-3"><?= htmlspecialchars($b['penulis']) ?></p>
                            <div class="flex justify-between items-center">
                                <span class="font-bold text-primary">Rp <?= number_format($b['harga'], 0, ',', '.') ?></span>
                            </div>
                            <div class="flex gap-2 mt-4">
                                <button onclick="toggleWishlist(<?= $b['book_id'] ?>)" class="flex-1 h-10 border border-red-500 text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg text-sm font-bold transition-colors">
                                    Hapus
                                </button>
                                <form action="<?= BASEURL ?>/buku/tambah_keranjang/<?= $b['book_id'] ?>" method="POST" class="flex-1">
                        <?= Csrf::getInputField() ?>
                                    <input type="hidden" name="qty" value="1">
                                    <button type="submit" class="w-full h-10 bg-primary text-white hover:bg-blue-700 rounded-lg text-sm font-bold transition-colors">
                                        Beli
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function toggleWishlist(bookId) {
    if(confirm('Hapus dari wishlist?')) {
        fetch('<?= BASEURL ?>/buku/toggle_wishlist', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'book_id=' + bookId
        })
        .then(r => r.json())
        .then(data => {
            window.location.reload();
        });
    }
}
</script>
