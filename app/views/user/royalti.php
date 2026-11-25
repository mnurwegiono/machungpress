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
                    <a href="<?= BASEURL ?>/user/wishlist" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-600 dark:text-gray-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:text-primary transition-colors">
                        <span class="material-symbols-outlined">favorite</span>
                        Wishlist
                    </a>
                    <a href="<?= BASEURL ?>/user/manuskrip" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-600 dark:text-gray-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:text-primary transition-colors">
                        <span class="material-symbols-outlined">description</span>
                        Manuskrip Saya
                    </a>
                    <a href="<?= BASEURL ?>/user/royalti" class="flex items-center gap-3 px-4 py-3 rounded-lg bg-blue-50 dark:bg-blue-900/20 text-primary font-bold transition-colors">
                        <span class="material-symbols-outlined fill">payments</span>
                        Royalti Penulis
                    </a>
                    <?php if ($data['user']['role'] === 'admin'): ?>
                    <a href="<?= BASEURL ?>/admin" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-600 dark:text-gray-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:text-primary transition-colors mt-4">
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
            <h1 class="text-2xl font-black text-[#111318] dark:text-white mb-6">Royalti Penulis</h1>
            
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
                <div class="bg-primary/10 border border-primary/20 p-6 rounded-xl">
                    <p class="text-sm text-primary mb-1 font-semibold">Total Pendapatan</p>
                    <h3 class="text-2xl font-black text-primary">Rp <?= number_format($data['stats']['total_amount'] ?? 0, 0, ',', '.') ?></h3>
                    <p class="text-xs text-primary/70 mt-2">Dari <?= $data['stats']['total_sold'] ?? 0 ?> buku terjual</p>
                </div>
                <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 p-6 rounded-xl">
                    <p class="text-sm text-green-700 dark:text-green-400 mb-1 font-semibold">Sudah Dibayar</p>
                    <h3 class="text-2xl font-black text-green-700 dark:text-green-400">Rp <?= number_format($data['stats']['paid_amount'] ?? 0, 0, ',', '.') ?></h3>
                </div>
                <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 p-6 rounded-xl">
                    <p class="text-sm text-yellow-700 dark:text-yellow-400 mb-1 font-semibold">Belum Dibayar</p>
                    <h3 class="text-2xl font-black text-yellow-700 dark:text-yellow-400">Rp <?= number_format($data['stats']['unpaid_amount'] ?? 0, 0, ',', '.') ?></h3>
                </div>
            </div>
            
            <div class="bg-white dark:bg-surface-dark border border-gray-100 dark:border-gray-800 rounded-xl overflow-hidden shadow-sm">
                <div class="p-6 border-b border-gray-100 dark:border-gray-800">
                    <h2 class="font-bold text-[#111318] dark:text-white">Riwayat Penjualan & Royalti</h2>
                </div>
                
                <?php if (empty($data['royalties'])): ?>
                    <div class="p-12 text-center">
                        <span class="material-symbols-outlined text-6xl text-gray-300 dark:text-gray-600 mb-4">payments</span>
                        <h3 class="text-xl font-bold text-[#111318] dark:text-white mb-2">Belum ada data royalti</h3>
                        <p class="text-gray-500">Buku Anda belum mencatatkan penjualan, atau Anda belum di-assign sebagai Penulis pada buku apapun.</p>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-800 text-gray-500 text-sm">
                                    <th class="p-4 font-semibold">Tanggal</th>
                                    <th class="p-4 font-semibold">Buku</th>
                                    <th class="p-4 font-semibold text-center">Terjual</th>
                                    <th class="p-4 font-semibold text-right">Royalti (10%)</th>
                                    <th class="p-4 font-semibold text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm">
                                <?php foreach ($data['royalties'] as $r): ?>
                                <tr class="border-b border-gray-50 dark:border-gray-800 last:border-0 hover:bg-gray-50 dark:hover:bg-gray-800/50">
                                    <td class="p-4 text-gray-500 whitespace-nowrap"><?= date('d M Y, H:i', strtotime($r['created_at'])) ?></td>
                                    <td class="p-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded bg-gray-100 flex-shrink-0 overflow-hidden">
                                                <img src="<?= $r['gambar'] ?>" class="w-full h-full object-cover">
                                            </div>
                                            <span class="font-bold text-[#111318] dark:text-white line-clamp-2"><?= htmlspecialchars($r['judul']) ?></span>
                                        </div>
                                    </td>
                                    <td class="p-4 text-center font-bold"><?= $r['qty_sold'] ?></td>
                                    <td class="p-4 text-right font-bold text-primary">Rp <?= number_format($r['amount'], 0, ',', '.') ?></td>
                                    <td class="p-4 text-center">
                                        <?php if ($r['status'] == 'paid'): ?>
                                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs font-bold">Dibayar</span>
                                        <?php else: ?>
                                            <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded text-xs font-bold">Belum Dibayar</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
