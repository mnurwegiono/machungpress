<div class="bg-[#f4f6f9] min-h-screen py-12">
    <div class="max-w-[1240px] mx-auto px-4">
        
        <div class="flex flex-col md:flex-row gap-8">
            <!-- Sidebar (Profil) -->
            <div class="w-full md:w-1/4">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col items-center relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-24 bg-gradient-to-r from-blue-900 to-[#1a2f4c]"></div>
                    
                    <img src="<?= htmlspecialchars($data['user']['foto']) ?>" class="w-24 h-24 rounded-full object-cover shadow-lg mb-4 relative z-10 border-4 border-white mt-8">
                    <h3 class="text-xl font-bold text-[#1a2a3a] mb-1 text-center"><?= htmlspecialchars($data['user']['nama']) ?></h3>
                    
                    <?php if ($data['is_author']): ?>
                        <span class="bg-amber-100 text-amber-700 text-xs font-bold px-3 py-1 rounded-full mb-4 flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">verified</span>
                            Penulis Resmi
                        </span>
                    <?php else: ?>
                        <span class="bg-gray-100 text-gray-500 text-xs font-bold px-3 py-1 rounded-full mb-4">
                            Pengguna Reguler
                        </span>
                    <?php endif; ?>
                    
                    <a href="<?= BASEURL ?>/user/profil" class="text-blue-600 font-medium hover:underline text-sm mt-2">Kembali ke Profil Utama</a>
                </div>
                
                <div class="bg-blue-50 border border-blue-100 rounded-xl p-5 mt-6">
                    <h4 class="font-bold text-blue-900 mb-2 text-sm flex items-center gap-2">
                        <span class="material-symbols-outlined">info</span> Informasi Royalti
                    </h4>
                    <p class="text-xs text-blue-800 leading-relaxed">
                        Royalti otomatis dihitung 10% dari setiap penjualan buku Anda yang telah berstatus <strong>Selesai (Diterima)</strong>. Dana yang berstatus 'Unpaid' dapat dicairkan setiap bulan.
                    </p>
                </div>
            </div>
            
            <!-- Area Royalti -->
            <div class="w-full md:w-3/4 flex flex-col gap-6">
                
                <?php if (!$data['is_author']): ?>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center flex flex-col items-center">
                        <span class="material-symbols-outlined text-6xl text-gray-300 mb-4">money_off</span>
                        <h2 class="text-2xl font-bold text-[#1a2a3a] mb-2">Belum Ada Karya Diterbitkan</h2>
                        <p class="text-gray-500 max-w-md mx-auto mb-6">Anda belum memiliki buku yang diterbitkan oleh Ma Chung Press. Kirimkan manuskrip Anda untuk mulai mendapatkan royalti!</p>
                        <a href="<?= BASEURL ?>/user/profil" class="bg-[#1a2a3a] text-white px-6 py-3 rounded-lg font-bold">Kirim Manuskrip Baru</a>
                    </div>
                <?php else: ?>
                    
                    <div class="flex items-center justify-between mb-2">
                        <h2 class="text-2xl font-serif font-bold text-[#1a2a3a]">Dasbor Finansial Penulis</h2>
                        <button class="bg-[#1a2f4c] text-white px-4 py-2 rounded-lg text-sm font-bold shadow flex items-center gap-2 hover:bg-blue-900 transition-colors">
                            <span class="material-symbols-outlined text-[18px]">print</span>
                            Cetak Laporan Pajak
                        </button>
                    </div>
                
                    <!-- Statistik Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Unpaid (Bisa ditarik) -->
                        <div class="bg-gradient-to-br from-green-500 to-emerald-700 rounded-2xl shadow-lg p-6 text-white relative overflow-hidden">
                            <span class="material-symbols-outlined absolute -right-6 -bottom-6 text-[120px] opacity-20 transform -rotate-12">account_balance_wallet</span>
                            <div class="relative z-10">
                                <h4 class="text-green-100 text-sm font-bold mb-1 uppercase tracking-widest">Saldo Tersedia (Unpaid)</h4>
                                <span class="text-3xl font-black block mb-4">Rp <?= number_format($data['stats']['unpaid_amount'] ?? 0, 0, ',', '.') ?></span>
                                <button class="w-full bg-white text-green-700 py-2 rounded-lg text-sm font-bold shadow-md hover:bg-green-50 transition-colors">
                                    Ajukan Pencairan Dana
                                </button>
                            </div>
                        </div>
                        
                        <!-- Paid (Sudah dicairkan) -->
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-center">
                            <div class="flex justify-between items-start mb-4">
                                <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center">
                                    <span class="material-symbols-outlined">payments</span>
                                </div>
                            </div>
                            <h4 class="text-gray-500 text-sm font-bold mb-1 uppercase tracking-widest">Total Telah Dicairkan</h4>
                            <span class="text-2xl font-black text-[#1a2a3a]">Rp <?= number_format($data['stats']['paid_amount'] ?? 0, 0, ',', '.') ?></span>
                        </div>
                        
                        <!-- Total Penjualan -->
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-center">
                            <div class="flex justify-between items-start mb-4">
                                <div class="w-10 h-10 bg-amber-50 text-amber-600 rounded-full flex items-center justify-center">
                                    <span class="material-symbols-outlined">auto_stories</span>
                                </div>
                            </div>
                            <h4 class="text-gray-500 text-sm font-bold mb-1 uppercase tracking-widest">Total Eksemplar Terjual</h4>
                            <span class="text-2xl font-black text-[#1a2a3a]"><?= $data['stats']['total_sold'] ?? 0 ?> Buku</span>
                        </div>
                    </div>
                    
                    <!-- Riwayat Penjualan Buku -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mt-2">
                        <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                            <h3 class="text-lg font-bold text-[#1a2a3a]">Rincian Transaksi Royalti</h3>
                        </div>
                        <div class="p-0 overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-white text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                                        <th class="py-4 px-6 font-semibold">Tanggal</th>
                                        <th class="py-4 px-6 font-semibold">Buku Terjual</th>
                                        <th class="py-4 px-6 font-semibold text-center">Qty</th>
                                        <th class="py-4 px-6 font-semibold text-right">Royalti Diterima</th>
                                        <th class="py-4 px-6 font-semibold text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm">
                                    <?php if(empty($data['history'])): ?>
                                        <tr>
                                            <td colspan="5" class="py-12 text-center text-gray-400">Belum ada data royalti. Data akan muncul setelah pesanan buku Anda berstatus 'Selesai'.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach($data['history'] as $hist): ?>
                                        <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition-colors">
                                            <td class="py-4 px-6 text-gray-500 text-xs">
                                                <?= date('d M Y', strtotime($hist['created_at'])) ?><br>
                                                <?= date('H:i', strtotime($hist['created_at'])) ?>
                                            </td>
                                            <td class="py-4 px-6">
                                                <div class="flex items-center gap-3">
                                                    <img src="<?= htmlspecialchars($hist['gambar']) ?>" class="w-10 h-14 object-cover rounded shadow-sm">
                                                    <div>
                                                        <span class="font-bold text-[#1a2a3a] line-clamp-1 max-w-[250px]"><?= htmlspecialchars($hist['judul']) ?></span>
                                                        <span class="text-xs text-gray-500">Harga: Rp <?= number_format($hist['harga'], 0, ',', '.') ?></span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-4 px-6 text-center font-bold text-gray-700"><?= $hist['qty_sold'] ?></td>
                                            <td class="py-4 px-6 text-right font-bold text-green-600">+ Rp <?= number_format($hist['amount'], 0, ',', '.') ?></td>
                                            <td class="py-4 px-6 text-center">
                                                <?php if($hist['status'] == 'paid'): ?>
                                                    <span class="bg-gray-100 text-gray-600 text-xs font-bold px-2 py-1 rounded uppercase">Dibayar</span>
                                                <?php else: ?>
                                                    <span class="bg-amber-50 border border-amber-200 text-amber-600 text-xs font-bold px-2 py-1 rounded uppercase">Unpaid</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
                
            </div>
        </div>
    </div>
</div>
