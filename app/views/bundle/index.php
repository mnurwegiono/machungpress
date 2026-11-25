<div class="bg-[#1a2f4c] py-12 mb-8">
    <div class="max-w-[1240px] mx-auto px-4 text-center">
        <h1 class="text-4xl font-serif font-bold text-white mb-4">Paket Hemat (Bundling)</h1>
        <p class="text-gray-300 max-w-2xl mx-auto text-lg">Dapatkan koleksi buku terbaik Ma Chung Press dengan harga jauh lebih terjangkau. Cocok untuk mahasiswa baru dan dosen.</p>
    </div>
</div>

<div class="max-w-[1240px] mx-auto px-4 mb-20">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach ($data['bundles'] as $bundle): ?>
            <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 flex flex-col">
                <div class="relative h-[250px] bg-gradient-to-br from-gray-100 to-gray-200 p-6 flex justify-center items-center overflow-hidden group">
                    <!-- Overlay background -->
                    <div class="absolute inset-0 bg-cover bg-center opacity-30" style="background-image: url('<?= htmlspecialchars($bundle['gambar']) ?>');"></div>
                    
                    <!-- Fan display of books -->
                    <div class="relative z-10 flex -space-x-12 group-hover:space-x-2 transition-all duration-500">
                        <?php $zindex = 30; foreach (array_slice($bundle['books'], 0, 3) as $book): ?>
                            <img src="<?= htmlspecialchars($book['gambar']) ?>" class="w-32 h-48 object-cover rounded shadow-2xl border border-white transform transition-transform duration-500 group-hover:-translate-y-4 group-hover:rotate-0" style="z-index: <?= $zindex ?>; transform: rotate(<?= rand(-10, 10) ?>deg);" alt="<?= htmlspecialchars($book['judul']) ?>">
                        <?php $zindex -= 10; endforeach; ?>
                    </div>
                    
                    <!-- Discount Ribbon -->
                    <?php 
                        $savings = $bundle['normal_price'] - $bundle['harga']; 
                        $percent = ($bundle['normal_price'] > 0) ? round(($savings / $bundle['normal_price']) * 100) : 0;
                    ?>
                    <?php if ($percent > 0): ?>
                    <div class="absolute top-4 right-4 bg-red-600 text-white font-bold py-1 px-3 rounded-full text-sm z-20 shadow-lg">
                        Hemat <?= $percent ?>%
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="p-6 flex flex-col flex-grow">
                    <h2 class="text-xl font-bold text-[#1a2a3a] mb-2 font-serif leading-tight">
                        <a href="<?= BASEURL ?>/bundle/detail/<?= $bundle['id'] ?>" class="hover:text-red-600 transition-colors"><?= htmlspecialchars($bundle['judul']) ?></a>
                    </h2>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                        <?= htmlspecialchars($bundle['deskripsi']) ?>
                    </p>
                    
                    <div class="mt-auto pt-4 border-t border-gray-100">
                        <div class="flex justify-between items-end mb-4">
                            <div>
                                <span class="text-xs text-gray-500 block mb-1">Total Harga Normal:</span>
                                <span class="text-sm text-gray-400 line-through">Rp <?= number_format($bundle['normal_price'], 0, ',', '.') ?></span>
                            </div>
                            <div class="text-right">
                                <span class="text-xs text-red-600 font-bold block mb-1">Harga Paket:</span>
                                <span class="text-2xl font-black text-[#1a2a3a]">Rp <?= number_format($bundle['harga'], 0, ',', '.') ?></span>
                            </div>
                        </div>
                        
                        <a href="<?= BASEURL ?>/bundle/detail/<?= $bundle['id'] ?>" class="block w-full text-center bg-[#1a2f4c] text-white py-3 rounded-xl font-bold hover:bg-[#b30000] transition-colors shadow-md">
                            Lihat Isi Paket
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <?php if (empty($data['bundles'])): ?>
        <div class="text-center py-20">
            <span class="material-symbols-outlined text-6xl text-gray-300 mb-4">inventory_2</span>
            <h3 class="text-xl font-bold text-gray-500">Belum ada paket bundling yang tersedia saat ini.</h3>
        </div>
    <?php endif; ?>
</div>
