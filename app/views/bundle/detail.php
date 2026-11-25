<div class="bg-[#f4f6f9] py-12">
    <div class="max-w-[1240px] mx-auto px-4">
        
        <!-- Breadcrumb -->
        <nav class="flex text-sm text-gray-500 mb-8 font-medium">
            <a href="<?= BASEURL ?>" class="hover:text-red-600 transition-colors">Home</a>
            <span class="mx-2">/</span>
            <a href="<?= BASEURL ?>/bundle" class="hover:text-red-600 transition-colors">Paket Hemat</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900"><?= htmlspecialchars($data['bundle']['judul']) ?></span>
        </nav>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-12">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-0">
                
                <!-- Kiri: Banner Paket -->
                <div class="md:col-span-5 bg-gradient-to-br from-[#1a2f4c] to-[#0f1922] p-8 flex flex-col justify-center items-center relative overflow-hidden">
                    <!-- Fan display -->
                    <div class="relative z-10 flex -space-x-16 mb-8 hover:space-x-2 transition-all duration-500">
                        <?php $zindex = 30; foreach (array_slice($data['books'], 0, 3) as $book): ?>
                            <img src="<?= htmlspecialchars($book['gambar']) ?>" class="w-40 h-60 object-cover rounded-lg shadow-2xl border-2 border-white/20 transform" style="z-index: <?= $zindex ?>; transform: rotate(<?= rand(-15, 15) ?>deg);" alt="<?= htmlspecialchars($book['judul']) ?>">
                        <?php $zindex -= 10; endforeach; ?>
                    </div>
                    
                    <h2 class="text-2xl font-serif font-bold text-white text-center mb-2"><?= htmlspecialchars($data['bundle']['judul']) ?></h2>
                    <p class="text-blue-200 text-sm">Paket Khusus Penawaran Terbatas</p>
                    
                    <?php 
                        $savings = $data['normal_price'] - $data['bundle']['harga']; 
                        $percent = ($data['normal_price'] > 0) ? round(($savings / $data['normal_price']) * 100) : 0;
                    ?>
                    <?php if ($percent > 0): ?>
                    <div class="absolute top-6 left-6 bg-red-600 text-white font-bold py-1 px-4 rounded-full shadow-lg">
                        DISKON <?= $percent ?>%
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Kanan: Detail & Aksi -->
                <div class="md:col-span-7 p-8 md:p-12 flex flex-col">
                    <h1 class="text-3xl font-serif font-bold text-[#1a2a3a] mb-4"><?= htmlspecialchars($data['bundle']['judul']) ?></h1>
                    
                    <p class="text-gray-600 mb-8 leading-relaxed text-lg">
                        <?= nl2br(htmlspecialchars($data['bundle']['deskripsi'])) ?>
                    </p>
                    
                    <div class="bg-red-50 p-6 rounded-xl border border-red-100 mb-8">
                        <div class="flex items-center gap-3 text-red-800 font-semibold mb-2">
                            <span class="material-symbols-outlined">payments</span>
                            Rincian Penghematan
                        </div>
                        <div class="flex justify-between items-center text-sm text-gray-500 mb-1">
                            <span>Beli Satuan:</span>
                            <span class="line-through">Rp <?= number_format($data['normal_price'], 0, ',', '.') ?></span>
                        </div>
                        <div class="flex justify-between items-center text-xl font-bold text-[#1a2a3a] mb-2">
                            <span>Harga Paket:</span>
                            <span>Rp <?= number_format($data['bundle']['harga'], 0, ',', '.') ?></span>
                        </div>
                        <div class="flex justify-between items-center text-sm font-bold text-green-600 pt-2 border-t border-red-200">
                            <span>Anda Hemat:</span>
                            <span>Rp <?= number_format($savings, 0, ',', '.') ?></span>
                        </div>
                    </div>
                    
                    <div class="mt-auto">
                        <form action="<?= BASEURL ?>/keranjang/update" method="POST" id="addToCartForm">
                            <input type="hidden" name="qty[<?= $data['bundle']['id'] ?>]" value="1">
                        </form>
                        <button type="button" onclick="document.getElementById('addToCartForm').submit()" class="w-full bg-[#b30000] text-white py-4 rounded-xl font-bold text-lg hover:bg-red-800 transition-colors shadow-lg shadow-red-900/20 flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined">shopping_cart</span>
                            Masukkan Paket ke Keranjang
                        </button>
                        
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <?php 
                                // Ambil affiliate code user jika ada
                                require_once 'app/models/User_model.php';
                                $um = new User_model();
                                $currUser = $um->getUserById($_SESSION['user_id']);
                                if ($currUser && !empty($currUser['affiliate_code'])):
                                    $shareLink = BASEURL . '/bundle/detail/' . $data['bundle']['id'] . '?ref=' . $currUser['affiliate_code'];
                            ?>
                            <div class="mt-4 pt-4 border-t border-gray-100 flex flex-col gap-2">
                                <span class="text-sm font-bold text-green-700 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px]">campaign</span> 
                                    Program Afiliasi (Komisi 10%)
                                </span>
                                <div class="flex gap-2">
                                    <input type="text" readonly value="<?= $shareLink ?>" class="flex-1 bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-xs text-gray-600 focus:outline-none">
                                    <button onclick="navigator.clipboard.writeText('<?= $shareLink ?>'); alert('Tautan disalin! Bagikan ke WhatsApp atau media sosial.');" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-bold shadow transition-colors">
                                        Copy Link
                                    </button>
                                </div>
                            </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
                
            </div>
        </div>

        <!-- Daftar Buku dalam Paket -->
        <h3 class="text-2xl font-serif font-bold text-[#1a2a3a] mb-6 flex items-center gap-2">
            <span class="material-symbols-outlined text-red-600">library_books</span>
            Isi Dalam Paket Ini
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
            <?php foreach ($data['books'] as $book): ?>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex gap-4 hover:shadow-md transition-shadow">
                <img src="<?= htmlspecialchars($book['gambar']) ?>" class="w-24 h-36 object-cover rounded shadow" alt="Cover">
                <div class="flex flex-col justify-center">
                    <h4 class="font-bold text-[#1a2a3a] text-lg mb-1"><?= htmlspecialchars($book['judul']) ?></h4>
                    <p class="text-sm text-gray-500 mb-2 font-medium">Oleh: <?= htmlspecialchars($book['penulis']) ?></p>
                    <div class="text-red-600 font-bold mt-auto">
                        Harga Satuan: Rp <?= number_format($book['harga'], 0, ',', '.') ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
    </div>
</div>
