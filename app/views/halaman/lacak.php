<div class="max-w-3xl mx-auto px-6 py-12 md:py-20 min-h-[70vh]">
    <!-- Header -->
    <div class="text-center mb-10">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 mb-4">
            <span class="material-symbols-outlined text-3xl">local_shipping</span>
        </div>
        <h1 class="text-3xl md:text-4xl font-black text-[#111318] dark:text-white mb-3">Lacak Pesanan</h1>
        <p class="text-gray-600 dark:text-gray-400">Masukkan Nomor Invoice Anda untuk mengetahui status pesanan terkini.</p>
    </div>

    <!-- Form -->
    <div class="bg-white dark:bg-[#1a2230] p-6 md:p-8 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 mb-8">
        <form action="<?= BASEURL ?>/halaman/lacak" method="POST" class="flex flex-col md:flex-row gap-4">
            <div class="flex-grow">
                <label for="invoice" class="sr-only">Nomor Invoice</label>
                <input type="text" name="invoice" id="invoice" placeholder="Contoh: ORD-1704123456" 
                       value="<?= isset($_POST['invoice']) ? htmlspecialchars($_POST['invoice']) : '' ?>"
                       class="w-full h-12 px-4 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-[#111318] dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all uppercase" required>
            </div>
            <button type="submit" class="h-12 px-8 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl flex items-center justify-center gap-2 transition-all shadow-lg shadow-blue-500/30 whitespace-nowrap">
                <span class="material-symbols-outlined">search</span>
                Lacak Sekarang
            </button>
        </form>

        <?php if (isset($data['error']) && $data['error']): ?>
            <div class="mt-4 p-4 rounded-xl bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-900/30 flex gap-3 text-red-600 dark:text-red-400 text-sm font-semibold">
                <span class="material-symbols-outlined">error</span>
                <span><?= htmlspecialchars($data['error']) ?></span>
            </div>
        <?php endif; ?>
    </div>

    <!-- Result -->
    <?php if (isset($data['order']) && $data['order']): ?>
        <div class="bg-white dark:bg-[#1a2230] rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden animation-fade-in">
            <div class="p-6 border-b border-gray-100 dark:border-gray-800 flex flex-wrap justify-between items-center gap-4 bg-gray-50 dark:bg-gray-800/50">
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Nomor Invoice</p>
                    <p class="text-lg font-black text-[#111318] dark:text-white"><?= htmlspecialchars($data['order']['invoice']) ?></p>
                </div>
                <div class="text-right">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Tanggal Pesanan</p>
                    <p class="text-sm font-semibold text-[#111318] dark:text-white"><?= date('d M Y, H:i', strtotime($data['order']['created_at'])) ?></p>
                </div>
            </div>

            <div class="p-6 md:p-8">
                <!-- Status Timeline -->
                <div class="mb-10">
                    <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">Status Pesanan:</h3>
                    
                    <?php 
                        $status = $data['order']['status_pesanan'];
                        $isPaid = $data['order']['status_pembayaran'] === 'Sudah Bayar';
                        
                        $statusColor = 'bg-gray-200 dark:bg-gray-700 text-gray-500';
                        $statusIcon = 'pending';
                        
                        if ($status === 'Dikirim' || $status === 'Selesai') {
                            $statusColor = 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400 border border-blue-200 dark:border-blue-800';
                            $statusIcon = 'local_shipping';
                        } elseif ($status === 'Diproses' && $isPaid) {
                            $statusColor = 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400 border border-amber-200 dark:border-amber-800';
                            $statusIcon = 'inventory_2';
                        } elseif ($status === 'Batal') {
                            $statusColor = 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400 border border-red-200 dark:border-red-800';
                            $statusIcon = 'cancel';
                        }
                    ?>
                    
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full font-bold text-sm <?= $statusColor ?>">
                        <span class="material-symbols-outlined !text-[18px]"><?= $statusIcon ?></span>
                        <?= htmlspecialchars($status) ?>
                    </div>
                </div>

                <!-- Resi Info -->
                <?php if (!empty($data['order']['resi'])): ?>
                    <div class="mb-8 p-5 rounded-xl bg-blue-50 dark:bg-blue-900/20 border border-blue-100 dark:border-blue-900/30">
                        <div class="flex items-center gap-3 text-blue-800 dark:text-blue-300 mb-2">
                            <span class="material-symbols-outlined">receipt_long</span>
                            <h3 class="font-bold">Nomor Resi Pengiriman</h3>
                        </div>
                        <p class="text-2xl font-black text-[#111318] dark:text-white tracking-widest uppercase ml-9">
                            <?= htmlspecialchars($data['order']['resi']) ?>
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-2 ml-9">
                            Silakan salin nomor resi di atas dan gunakan pada situs web ekspedisi terkait untuk melacak posisi paket secara *real-time*.
                        </p>
                    </div>
                <?php endif; ?>

                <!-- Order Items -->
                <div>
                    <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4 border-b border-gray-100 dark:border-gray-800 pb-2">Rincian Buku:</h3>
                    <div class="space-y-4">
                        <?php foreach ($data['order']['items'] as $item): ?>
                            <div class="flex gap-4 items-center">
                                <?php if (!empty($item['gambar'])): ?>
                                    <img src="<?= BASEURL ?>/public/uploads/<?= $item['gambar'] ?>" alt="Buku" class="w-12 h-16 object-cover rounded shadow-sm">
                                <?php else: ?>
                                    <div class="w-12 h-16 bg-gray-200 dark:bg-gray-700 rounded flex items-center justify-center">
                                        <span class="material-symbols-outlined text-gray-400 text-sm">menu_book</span>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <p class="font-bold text-[#111318] dark:text-white text-sm line-clamp-1"><?= htmlspecialchars($item['judul']) ?></p>
                                    <p class="text-xs text-gray-500 mt-1"><?= $item['qty'] ?> x Rp <?= number_format($item['harga'], 0, ',', '.') ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>
        </div>
    <?php endif; ?>
</div>

<style>
    .animation-fade-in {
        animation: fadeIn 0.5s ease-out forwards;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
