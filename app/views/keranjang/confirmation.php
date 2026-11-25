<?php $order = $data['order']; ?>
<div class="max-w-[720px] mx-auto px-4 py-16 w-full flex-grow flex flex-col items-center justify-center text-center">
    <div class="size-16 rounded-full bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 flex items-center justify-center mb-6">
        <span class="material-symbols-outlined !text-4xl">check_circle</span>
    </div>
    
    <h1 class="text-3xl font-black text-slate-900 dark:text-white mb-2">Pesanan Berhasil Dibuat!</h1>
    <p class="text-slate-500 dark:text-slate-400 mb-8 max-w-md">Terima kasih atas pesanan Anda. Silakan selesaikan pembayaran untuk memproses pengiriman buku.</p>

    <!-- Invoice Details Card -->
    <div class="w-full bg-white dark:bg-[#1a202c] border border-slate-200 dark:border-gray-700 rounded-xl p-6 shadow-sm mb-8 text-left">
        <div class="flex justify-between pb-3 border-b border-slate-100 dark:border-gray-800 text-sm mb-4">
            <span class="text-slate-500">Nomor Invoice</span>
            <span class="font-bold text-primary"><?= $order['invoice'] ?></span>
        </div>
        <div class="flex justify-between pb-3 border-b border-slate-100 dark:border-gray-800 text-sm mb-4">
            <span class="text-slate-500">Total Pembayaran</span>
            <span class="font-bold text-slate-900 dark:text-white">Rp <?= number_format($order['total'], 0, ',', '.') ?></span>
        </div>
        <div class="flex justify-between pb-3 border-b border-slate-100 dark:border-gray-800 text-sm mb-4">
            <span class="text-slate-500">Metode Pembayaran</span>
            <span class="font-bold text-slate-900 dark:text-white"><?= htmlspecialchars($order['metode_pembayaran']) ?></span>
        </div>
        
        <!-- Payment Instruction Mockup -->
        <div class="bg-slate-50 dark:bg-gray-850 p-4 rounded-xl mt-4">
            <h4 class="font-bold text-sm text-[#111318] dark:text-white mb-2">Petunjuk Pembayaran:</h4>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">Silakan transfer sesuai dengan nominal total ke rekening berikut:</p>
            <div class="flex items-center justify-between bg-white dark:bg-gray-850 border border-slate-200 dark:border-gray-700 p-3 rounded-lg mb-2">
                <div>
                    <span class="text-[10px] text-gray-400 uppercase font-semibold">Nomor Virtual Account</span>
                    <p class="font-mono font-bold text-sm text-[#111318] dark:text-white">8801208123456789</p>
                </div>
                <button onclick="navigator.clipboard.writeText('8801208123456789'); alert('Nomor rekening disalin!')" class="text-primary hover:underline text-xs font-bold">Salin</button>
            </div>
            <p class="text-[10px] text-gray-400">Pesanan akan otomatis terverifikasi setelah pembayaran diterima.</p>
        </div>
    </div>

    <!-- Action Links -->
    <div class="flex flex-wrap gap-4 justify-center w-full">
        <a href="<?= BASEURL ?>/user/profil" class="h-12 px-6 rounded-lg bg-primary hover:bg-blue-700 text-white font-bold flex items-center justify-center transition-all shadow-md">
            Pantau Pesanan Saya
        </a>
        <a href="<?= BASEURL ?>/buku" class="h-12 px-6 rounded-lg bg-transparent border border-slate-300 dark:border-gray-600 text-[#111318] dark:text-white hover:bg-slate-50 dark:hover:bg-gray-800 font-bold flex items-center justify-center transition-colors">
            Kembali ke Katalog
        </a>
    </div>
</div>
