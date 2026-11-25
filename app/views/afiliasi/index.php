<div class="bg-[#f4f6f9] min-h-screen py-12">
    <div class="max-w-[1240px] mx-auto px-4">
        
        <div class="flex flex-col md:flex-row gap-8">
            <!-- Sidebar (Profil) -->
            <div class="w-full md:w-1/4">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col items-center">
                    <img src="<?= htmlspecialchars($data['user']['foto']) ?>" class="w-32 h-32 rounded-full object-cover shadow mb-4">
                    <h3 class="text-xl font-bold text-[#1a2a3a] mb-1"><?= htmlspecialchars($data['user']['nama']) ?></h3>
                    <p class="text-gray-500 text-sm mb-4">Mahasiswa / Mitra Afiliasi</p>
                    
                    <a href="<?= BASEURL ?>/user/profil" class="text-blue-600 font-medium hover:underline text-sm">Kembali ke Profil Utama</a>
                </div>
            </div>
            
            <!-- Area Afiliasi -->
            <div class="w-full md:w-3/4 flex flex-col gap-6">
                
                <!-- Welcome Banner -->
                <div class="bg-gradient-to-br from-green-600 to-emerald-800 rounded-2xl shadow-lg p-8 text-white relative overflow-hidden">
                    <!-- Deco icon -->
                    <span class="material-symbols-outlined absolute -right-10 -bottom-10 text-[200px] opacity-10 transform -rotate-12">paid</span>
                    
                    <div class="relative z-10">
                        <h2 class="text-3xl font-serif font-bold mb-2">Program Reseller Mahasiswa</h2>
                        <p class="text-green-100 text-lg mb-6 max-w-xl">Hasilkan uang jajan tambahan dengan membagikan *link* buku ke teman-temanmu. Kamu mendapatkan komisi 10% untuk setiap buku yang terjual dari linkmu!</p>
                        
                        <div class="bg-white/10 backdrop-blur border border-white/20 p-4 rounded-xl flex items-center justify-between">
                            <div>
                                <span class="block text-green-200 text-sm font-semibold mb-1">Tautan Afiliasi Unik Kamu:</span>
                                <?php $affLink = BASEURL . '/buku?ref=' . $data['user']['affiliate_code']; ?>
                                <span class="font-mono text-xl tracking-wide select-all" id="affLink"><?= $affLink ?></span>
                            </div>
                            <button onclick="navigator.clipboard.writeText('<?= $affLink ?>'); alert('Tautan berhasil disalin!');" class="bg-white text-green-800 px-6 py-3 rounded-xl font-bold hover:bg-green-50 transition-colors shadow flex items-center gap-2">
                                <span class="material-symbols-outlined text-[20px]">content_copy</span>
                                Copy Link
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Statistik Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-center items-center">
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mb-4">
                            <span class="material-symbols-outlined text-2xl">mouse</span>
                        </div>
                        <h4 class="text-gray-500 text-sm font-bold mb-1 uppercase tracking-widest">Total Klik</h4>
                        <span class="text-3xl font-black text-[#1a2a3a]"><?= $data['total_klik'] ?></span>
                    </div>
                    
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-center items-center">
                        <div class="w-12 h-12 bg-green-50 text-green-600 rounded-full flex items-center justify-center mb-4">
                            <span class="material-symbols-outlined text-2xl">account_balance_wallet</span>
                        </div>
                        <h4 class="text-gray-500 text-sm font-bold mb-1 uppercase tracking-widest">Saldo Tersedia</h4>
                        <span class="text-3xl font-black text-green-600">Rp <?= number_format($data['user']['affiliate_balance'], 0, ',', '.') ?></span>
                    </div>
                    
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-center items-center">
                        <button class="w-full bg-[#1a2a3a] text-white py-4 rounded-xl font-bold hover:bg-blue-900 transition-colors shadow-md h-full flex flex-col items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-3xl">request_quote</span>
                            Tarik Dana (Withdraw)
                        </button>
                    </div>
                </div>
                
                <!-- Riwayat Komisi -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-[#1a2a3a]">Riwayat Komisi (Penjualan Terakhir)</h3>
                    </div>
                    <div class="p-0 overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 text-gray-500 text-sm">
                                    <th class="py-3 px-6 font-semibold">Tanggal</th>
                                    <th class="py-3 px-6 font-semibold">Invoice Pembeli</th>
                                    <th class="py-3 px-6 font-semibold">Total Belanja</th>
                                    <th class="py-3 px-6 font-semibold text-right">Komisi Didapat</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm">
                                <?php if(empty($data['history'])): ?>
                                    <tr>
                                        <td colspan="4" class="py-8 text-center text-gray-400">Belum ada penjualan dari tautan Anda. Ayo semangat promosi!</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($data['history'] as $hist): ?>
                                    <tr class="border-b border-gray-50 hover:bg-gray-50">
                                        <td class="py-4 px-6 text-gray-600"><?= date('d M Y H:i', strtotime($hist['created_at'])) ?></td>
                                        <td class="py-4 px-6 font-medium text-[#1a2a3a]">#<?= htmlspecialchars($hist['invoice']) ?></td>
                                        <td class="py-4 px-6 text-gray-600">Rp <?= number_format($hist['total'], 0, ',', '.') ?></td>
                                        <td class="py-4 px-6 text-right font-bold text-green-600">+Rp <?= number_format($hist['commission_amount'], 0, ',', '.') ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>
