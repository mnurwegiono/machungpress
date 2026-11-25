<div class="max-w-[1200px] mx-auto px-4 md:px-10 py-6 md:py-10 w-full flex-grow">
    <!-- Breadcrumbs -->
    <nav class="flex mb-6 text-sm text-slate-500 dark:text-slate-400">
        <a class="hover:text-primary transition-colors" href="<?= BASEURL ?>">Beranda</a>
        <span class="mx-2">/</span>
        <span class="text-slate-900 dark:text-slate-200 font-medium">Keranjang Belanja</span>
    </nav>

    <!-- Page Heading -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 gap-4">
        <div>
            <h1 class="text-3xl md:text-4xl font-black tracking-tight text-slate-900 dark:text-white mb-2">Keranjang Belanja</h1>
            <p class="text-slate-500 dark:text-slate-400">Anda memiliki <?= count($data['cart_items']) ?> jenis buku dalam keranjang.</p>
        </div>
        <a class="text-primary font-medium hover:underline flex items-center gap-1" href="<?= BASEURL ?>/buku">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Lanjut Belanja
        </a>
    </div>

    <?php if (isset($_SESSION['flash'])): ?>
        <div class="mb-6 p-4 rounded-xl font-bold flex items-center gap-2 <?= $_SESSION['flash']['type'] === 'success' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300' : 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300' ?>">
            <span class="material-symbols-outlined"><?= $_SESSION['flash']['type'] === 'success' ? 'check_circle' : 'error' ?></span>
            <span><?= $_SESSION['flash']['message'] ?></span>
            <?php unset($_SESSION['flash']); ?>
        </div>
    <?php endif; ?>

    <?php if (empty($data['cart_items'])): ?>
        <div class="bg-white dark:bg-[#1a2130] rounded-xl p-12 text-center border border-gray-100 dark:border-gray-800 shadow-sm">
            <span class="material-symbols-outlined !text-6xl text-gray-300 mb-4">shopping_cart</span>
            <h3 class="text-lg font-bold text-[#111318] dark:text-white mb-2">Keranjang Belanja Kosong</h3>
            <p class="text-gray-500 dark:text-gray-400 max-w-md mx-auto mb-6">Anda belum menambahkan buku apapun ke keranjang belanja Anda.</p>
            <a href="<?= BASEURL ?>/buku" class="inline-block bg-primary text-white font-bold px-6 py-3 rounded-lg hover:bg-primary-dark transition-all">Jelajahi Katalog</a>
        </div>
    <?php else: ?>
        <form action="<?= BASEURL ?>/keranjang/update" method="POST">
                        <?= Csrf::getInputField() ?>
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Cart Items List -->
                <div class="flex-1 w-full">
                    <!-- Mobile Card View (Hidden on larger screens) -->
                    <div class="lg:hidden flex flex-col gap-4 mb-8">
                        <?php foreach ($data['cart_items'] as $item): ?>
                            <div class="bg-white dark:bg-[#1a202c] p-4 rounded-xl border border-slate-200 dark:border-gray-700 flex gap-4">
                                <div class="w-20 h-28 shrink-0 rounded-lg bg-gray-100 dark:bg-gray-800 overflow-hidden">
                                    <img class="w-full h-full object-cover" src="<?= $item['gambar'] ?>"/>
                                </div>
                                <div class="flex flex-col flex-1 justify-between">
                                    <div>
                                        <h3 class="font-bold text-slate-900 dark:text-white line-clamp-2"><?= htmlspecialchars($item['judul']) ?></h3>
                                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1"><?= htmlspecialchars($item['penulis']) ?></p>
                                    </div>
                                    <div class="flex items-end justify-between mt-3">
                                        <div class="font-bold text-primary">Rp <?= number_format($item['harga'], 0, ',', '.') ?></div>
                                        <div class="flex items-center border border-slate-200 dark:border-gray-700 rounded-lg bg-slate-50 dark:bg-gray-800">
                                            <input name="qty[<?= $item['id'] ?>]" class="w-10 text-center bg-transparent border-none text-sm p-1 text-[#111318] dark:text-white font-bold" type="number" min="1" max="<?= $item['stok'] ?>" value="<?= $item['qty'] ?>"/>
                                        </div>
                                        <a href="<?= BASEURL ?>/keranjang/hapus/<?= $item['id'] ?>" class="text-red-500">Hapus</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Desktop Table View -->
                    <div class="hidden lg:block overflow-hidden rounded-xl border border-slate-200 dark:border-gray-700 bg-white dark:bg-[#1a202c] shadow-sm">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-slate-50 dark:bg-gray-800/50 border-b border-slate-200 dark:border-gray-700 text-slate-500 dark:text-slate-400 text-sm uppercase tracking-wider font-semibold">
                                    <th class="px-6 py-4">Produk Buku</th>
                                    <th class="px-6 py-4 w-32">Harga</th>
                                    <th class="px-6 py-4 w-40 text-center">Kuantitas</th>
                                    <th class="px-6 py-4 w-32 text-right">Subtotal</th>
                                    <th class="px-6 py-4 w-16"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-gray-800">
                                <?php foreach ($data['cart_items'] as $item): ?>
                                    <tr class="group hover:bg-slate-50 dark:hover:bg-gray-800/30 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-4">
                                                <div class="w-16 h-20 shrink-0 rounded-md bg-gray-100 dark:bg-gray-800 overflow-hidden shadow-sm">
                                                    <img class="w-full h-full object-cover" src="<?= $item['gambar'] ?>"/>
                                                </div>
                                                <div>
                                                    <h3 class="font-bold text-slate-900 dark:text-white text-base"><?= htmlspecialchars($item['judul']) ?></h3>
                                                    <p class="text-sm text-slate-500 dark:text-slate-400"><?= htmlspecialchars($item['penulis']) ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm font-medium text-slate-600 dark:text-slate-300">
                                            Rp <?= number_format($item['harga'], 0, ',', '.') ?>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center justify-center border border-slate-200 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 w-fit mx-auto">
                                                <input name="qty[<?= $item['id'] ?>]" class="w-16 text-center bg-transparent border-none text-slate-900 dark:text-white font-medium p-2 focus:ring-0" type="number" min="1" max="<?= $item['stok'] ?>" value="<?= $item['qty'] ?>"/>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-right font-bold text-slate-900 dark:text-white">
                                            Rp <?= number_format($item['subtotal'], 0, ',', '.') ?>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="<?= BASEURL ?>/keranjang/hapus/<?= $item['id'] ?>" class="text-slate-400 hover:text-red-500 transition-colors p-2 rounded-full hover:bg-red-50 dark:hover:bg-red-900/20" title="Hapus Item">
                                                <span class="material-symbols-outlined text-xl">delete</span>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Update button -->
                    <div class="flex justify-between mt-4">
                        <button type="submit" class="bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 text-[#111318] dark:text-white font-bold h-12 px-6 rounded-lg transition-colors">
                            Perbarui Keranjang
                        </button>
                    </div>
                </div>

                <!-- Order Summary Sidebar -->
                <div class="w-full lg:w-96">
                    <div class="bg-white dark:bg-[#1a202c] border border-slate-200 dark:border-gray-700 rounded-xl p-6 shadow-sm sticky top-24">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-6">Ringkasan Belanja</h3>
                        <div class="space-y-4 text-sm mb-6">
                            <div class="flex justify-between text-slate-500 dark:text-slate-400 pb-4 border-b border-slate-100 dark:border-gray-800">
                                <span>Subtotal</span>
                                <span class="font-semibold text-slate-900 dark:text-white">Rp <?= number_format($data['subtotal'], 0, ',', '.') ?></span>
                            </div>
                            <div class="flex justify-between text-slate-500 dark:text-slate-400 pb-4 border-b border-slate-100 dark:border-gray-800">
                                <span>Biaya Pengiriman</span>
                                <span class="text-green-600 font-bold">Gratis Ongkir</span>
                            </div>
                            <?php 
                            $totalTagihan = $data['subtotal'];
                            if (isset($_SESSION['promo'])): 
                                $totalTagihan -= $_SESSION['promo']['discount'];
                            ?>
                                <div class="flex justify-between text-slate-500 dark:text-slate-400 pb-4 border-b border-slate-100 dark:border-gray-800">
                                    <div class="flex items-center gap-1">
                                        <span>Promo (<span class="font-bold"><?= htmlspecialchars($_SESSION['promo']['code']) ?></span>)</span>
                                        <a href="<?= BASEURL ?>/keranjang/remove_promo" class="text-red-500 hover:text-red-700 ml-1 text-xs font-bold">[Hapus]</a>
                                    </div>
                                    <span class="text-red-500 font-bold">- Rp <?= number_format($_SESSION['promo']['discount'], 0, ',', '.') ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="flex justify-between text-base font-bold pt-2">
                                <span>Total Tagihan</span>
                                <span class="text-primary">Rp <?= number_format($totalTagihan > 0 ? $totalTagihan : 0, 0, ',', '.') ?></span>
                            </div>
                        </div>

                        <!-- Form Promo -->
                        <?php if (!isset($_SESSION['promo'])): ?>
                            <div class="mb-6 pt-4 border-t border-slate-100 dark:border-gray-800">
                                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 block mb-2">Punya Kode Promo?</label>
                                <div class="flex gap-2">
                                    <input type="text" form="form-promo" name="promo_code" class="form-input flex-1 rounded-lg border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-sm focus:border-primary focus:ring-primary px-3 py-2" placeholder="Masukkan kode">
                                    <button type="submit" form="form-promo" class="bg-gray-800 dark:bg-gray-700 hover:bg-gray-900 text-white px-4 py-2 rounded-lg text-sm font-bold transition-colors">Terapkan</button>
                                </div>
                            </div>
                        <?php endif; ?>

                        <a href="<?= BASEURL ?>/keranjang/checkout" class="w-full bg-primary hover:bg-blue-700 text-white font-bold h-12 rounded-lg shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2">
                            <span>Lanjut ke Pembayaran</span>
                            <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>
        </form>
        <form id="form-promo" action="<?= BASEURL ?>/keranjang/apply_promo" method="POST"></form>
    <?php endif; ?>
</div>

<script>
    // Sync mobile and desktop quantity inputs
    document.querySelectorAll('input[name^="qty["]').forEach(input => {
        input.addEventListener('input', function() {
            const name = this.getAttribute('name');
            document.querySelectorAll(`input[name="${name}"]`).forEach(other => {
                if (other !== this) {
                    other.value = this.value;
                }
            });
        });
    });
</script>
