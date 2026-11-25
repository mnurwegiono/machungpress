<!-- Hero Banner Slider (UGM Press Style) -->
<style>
    /* Carousel Styles */
    .hero-carousel {
        position: relative;
        overflow: hidden;
        width: 100%;
    }
    .carousel-inner {
        display: flex;
        transition: transform 0.6s ease-in-out;
        width: 100%;
    }
    .carousel-item {
        min-width: 100%;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .carousel-indicators {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 8px;
        z-index: 20;
    }
    .indicator {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background-color: rgba(26, 42, 58, 0.4);
        cursor: pointer;
        transition: background-color 0.3s;
    }
    .indicator.active {
        background-color: #b30000;
        width: 20px;
        border-radius: 5px;
    }
    .carousel-control {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 40px;
        height: 40px;
        background: rgba(255,255,255,0.7);
        border: 1px solid #ddd;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 20;
        color: #1a2a3a;
        transition: all 0.2s;
    }
    .carousel-control:hover {
        background: #1a2a3a;
        color: white;
        border-color: #1a2a3a;
    }
    .carousel-control.prev { left: 20px; }
    .carousel-control.next { right: 20px; }
</style>

<section class="hero-carousel bg-gradient-to-r from-[#eef2f5] to-[#f8f9fa] border-b border-gray-300 group">
    <div class="carousel-inner" id="heroCarousel">
        
        <?php if (!empty($data['banners'])): ?>
            <?php foreach ($data['banners'] as $banner): ?>
            <div class="carousel-item">
                <div class="max-w-[1240px] w-full mx-auto min-h-[360px] md:min-h-[420px] flex items-center relative z-10 px-4 py-12 md:py-0">
                    <div class="flex-1 max-w-3xl pr-8">
                        <h1 class="text-4xl md:text-[54px] font-serif font-bold text-[#1a2a3a] leading-[1.1] mb-2 uppercase tracking-wide">
                            <?= htmlspecialchars($banner['title_primary']) ?><br>
                            <span style="color: <?= htmlspecialchars($banner['text_color']) ?>"><?= htmlspecialchars($banner['title_secondary']) ?></span>
                        </h1>
                        
                        <?php if(!empty($banner['description'])): ?>
                            <div class="mt-4 mb-8">
                                <?= $banner['description'] // Allow HTML for icons ?>
                            </div>
                        <?php endif; ?>
                        
                        <a href="<?= BASEURL ?><?= htmlspecialchars($banner['button_link']) ?>" class="inline-flex items-center justify-between border-2 border-[#1a2a3a] text-[#1a2a3a] font-bold px-6 py-3 w-[260px] hover:bg-[#1a2a3a] hover:text-white transition-colors uppercase tracking-widest text-[13px] bg-white">
                            <?= htmlspecialchars($banner['button_text']) ?>
                            <span class="material-symbols-outlined"><?= htmlspecialchars($banner['button_icon']) ?></span>
                        </a>
                    </div>
                    <!-- Background Graphic -->
                    <div class="absolute right-0 bottom-0 top-0 w-1/3 md:w-1/2 opacity-30 md:opacity-100 flex items-center justify-center pointer-events-none pr-12">
                        <?php if ($banner['image_type'] == 'image'): ?>
                            <img src="<?= BASEURL ?>/public/uploads/<?= htmlspecialchars($banner['image_content']) ?>" alt="Banner Graphic" class="h-[90%] w-auto object-contain mix-blend-multiply" />
                        <?php else: ?>
                            <span class="material-symbols-outlined text-[200px] opacity-20 transform rotate-12" style="color: <?= htmlspecialchars($banner['text_color']) ?>"><?= htmlspecialchars($banner['image_content']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <!-- Fallback Static Slide if DB is empty -->
            <div class="carousel-item">
                <div class="max-w-[1240px] w-full mx-auto min-h-[360px] md:min-h-[420px] flex items-center relative z-10 px-4 py-12 md:py-0">
                    <div class="flex-1 max-w-3xl pr-8">
                        <h1 class="text-4xl md:text-[54px] font-serif font-bold text-[#1a2a3a] leading-[1.1] mb-2 uppercase tracking-wide">
                            WELCOME TO<br>
                            <span class="text-[#b30000]">MA CHUNG PRESS</span>
                        </h1>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <!-- Controls -->
    <button class="carousel-control prev opacity-0 group-hover:opacity-100" onclick="moveSlide(-1)">
        <span class="material-symbols-outlined">chevron_left</span>
    </button>
    <button class="carousel-control next opacity-0 group-hover:opacity-100" onclick="moveSlide(1)">
        <span class="material-symbols-outlined">chevron_right</span>
    </button>

    <!-- Indicators -->
    <div class="carousel-indicators" id="carouselIndicators">
        <?php if (!empty($data['banners'])): ?>
            <?php foreach ($data['banners'] as $i => $banner): ?>
                <div class="indicator <?= $i === 0 ? 'active' : '' ?>" onclick="goToSlide(<?= $i ?>)"></div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="indicator active" onclick="goToSlide(0)"></div>
        <?php endif; ?>
    </div>
</section>

<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.carousel-item');
    const indicators = document.querySelectorAll('.indicator');
    const carouselInner = document.getElementById('heroCarousel');
    let slideInterval;

    function updateSlider() {
        carouselInner.style.transform = `translateX(-${currentSlide * 100}%)`;
        indicators.forEach((ind, index) => {
            ind.classList.toggle('active', index === currentSlide);
        });
    }

    function moveSlide(direction) {
        currentSlide = (currentSlide + direction + slides.length) % slides.length;
        updateSlider();
        resetTimer();
    }

    function goToSlide(index) {
        currentSlide = index;
        updateSlider();
        resetTimer();
    }

    function startTimer() {
        slideInterval = setInterval(() => {
            moveSlide(1);
        }, 5000); // 5 seconds
    }

    function resetTimer() {
        clearInterval(slideInterval);
        startTimer();
    }

    // Initialize auto-slide
    startTimer();
</script>

<!-- Mega Search Bar -->
<section class="w-full px-4 relative z-20 -mt-10 mb-6 flex justify-center pointer-events-none">
    <div class="max-w-[800px] w-full bg-white rounded-full shadow-2xl p-2 flex items-center border border-gray-100 pointer-events-auto">
        <form action="<?= BASEURL ?>/buku" method="GET" class="w-full flex items-center">
            <span class="material-symbols-outlined text-gray-400 ml-4 text-2xl">search</span>
            <input type="text" name="keyword" placeholder="Cari Judul Buku, Nama Penulis, atau ISBN..." class="w-full px-4 py-3 bg-transparent focus:outline-none text-gray-700 font-medium">
            <button type="submit" class="bg-[#1a2a3a] text-white px-8 py-3 rounded-full font-bold hover:bg-[#b30000] transition-colors shadow-md">
                Cari
            </button>
        </form>
    </div>
</section>

<?php if(isset($data['live_event']) && $data['live_event']): ?>
<!-- Live Event Banner -->
<section class="bg-[#1a2a3a] py-4 border-y border-[#0f1a24] mb-8">
    <div class="max-w-[1240px] mx-auto px-4">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="bg-red-600 text-white text-xs font-bold px-3 py-1.5 rounded-full flex items-center gap-2 animate-pulse shadow-lg shadow-red-600/50">
                    <span class="w-2 h-2 rounded-full bg-white"></span> LIVE SEKARANG
                </div>
                <h3 class="text-white font-bold text-sm md:text-base leading-snug"><?= htmlspecialchars($data['live_event']['judul']) ?></h3>
            </div>
            <a href="<?= BASEURL ?>/live/watch/<?= $data['live_event']['id'] ?>" class="bg-white text-[#1a2a3a] hover:bg-gray-100 px-6 py-2 rounded font-bold text-sm transition-colors whitespace-nowrap shadow">
                Tonton & Ikut Diskusinya
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Trust Indicators Section -->
<section class="w-full bg-white py-10 px-4 border-b border-gray-200">
    <div class="max-w-[1240px] mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="flex items-center gap-4 p-4 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="w-14 h-14 bg-blue-50 text-blue-700 flex items-center justify-center rounded-full flex-shrink-0">
                <span class="material-symbols-outlined text-3xl">verified</span>
            </div>
            <div>
                <h4 class="font-bold text-[#1a2a3a] text-lg">Peer-Reviewed</h4>
                <p class="text-sm text-gray-500">Semua naskah melalui proses telaah sejawat yang ketat.</p>
            </div>
        </div>
        <div class="flex items-center gap-4 p-4 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="w-14 h-14 bg-green-50 text-green-700 flex items-center justify-center rounded-full flex-shrink-0">
                <span class="material-symbols-outlined text-3xl">public</span>
            </div>
            <div>
                <h4 class="font-bold text-[#1a2a3a] text-lg">Global & Open Access</h4>
                <p class="text-sm text-gray-500">Mendukung penyebaran ilmu pengetahuan tanpa batas.</p>
            </div>
        </div>
        <div class="flex items-center gap-4 p-4 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="w-14 h-14 bg-amber-50 text-amber-700 flex items-center justify-center rounded-full flex-shrink-0">
                <span class="material-symbols-outlined text-3xl">local_shipping</span>
            </div>
            <div>
                <h4 class="font-bold text-[#1a2a3a] text-lg">Pengiriman Cepat</h4>
                <p class="text-sm text-gray-500">Buku fisik dikirim dengan aman ke seluruh Indonesia.</p>
            </div>
        </div>
    </div>
</section>

<!-- Subjek Ilmu (Category) Section -->
<section class="w-full bg-[#f8f9fa] py-16 px-4 flex justify-center">
    <div class="max-w-[1240px] w-full flex flex-col">
        <div class="flex justify-between items-end border-b border-gray-300 pb-2 mb-8">
            <h2 class="text-xl font-bold text-[#1a2a3a] tracking-wide uppercase">Jelajahi Subjek Ilmu</h2>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            <?php 
                $icons = ['Sastra' => 'menu_book', 'Hukum' => 'gavel', 'Sains' => 'science', 'Ekonomi' => 'query_stats', 'Pendidikan' => 'school', 'Teknologi' => 'memory'];
                foreach ($data['kategori'] as $index => $kat): 
                    $catName = htmlspecialchars($kat['kategori']);
                    $icon = isset($icons[$catName]) ? $icons[$catName] : 'auto_stories'; // Default icon
            ?>
            <a href="<?= BASEURL ?>/buku?category=<?= urlencode($catName) ?>" class="bg-white border border-gray-200 rounded-xl p-6 flex flex-col items-center justify-center text-center gap-3 hover:border-blue-500 hover:shadow-lg transition-all group">
                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center text-gray-500 group-hover:bg-blue-50 group-hover:text-blue-600 transition-colors">
                    <span class="material-symbols-outlined text-2xl"><?= $icon ?></span>
                </div>
                <span class="font-bold text-sm text-[#1a2a3a] group-hover:text-blue-600 transition-colors"><?= $catName ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Flash Sale / Promo Minggu Ini Section -->
<?php if (!empty($data['buku']) && count($data['buku']) > 0): 
    $promoBook = $data['buku'][0]; // Ambil buku pertama sebagai contoh promo
    $normalPrice = $promoBook['harga'] > 0 ? $promoBook['harga'] / 0.8 : 100000;
    $promoPrice = $normalPrice * 0.5; // Diskon 50%
?>
<section class="w-full bg-gradient-to-r from-[#b30000] to-[#7a0000] py-12 px-4 flex justify-center text-white relative overflow-hidden">
    <!-- Pattern Overlay -->
    <div class="absolute inset-0 opacity-10" style="background-image: repeating-linear-gradient(45deg, transparent, transparent 20px, #ffffff 20px, #ffffff 40px);"></div>
    
    <div class="max-w-[1240px] w-full flex flex-col md:flex-row items-center justify-between gap-10 relative z-10">
        <!-- Text & Timer -->
        <div class="w-full md:w-1/2 flex flex-col items-center md:items-start text-center md:text-left">
            <div class="bg-white text-[#b30000] font-black uppercase text-[11px] px-3 py-1 rounded-full mb-4 tracking-widest inline-block shadow-md">Penawaran Spesial</div>
            <h2 class="text-3xl md:text-5xl font-black mb-4 leading-tight drop-shadow-md">FLASH SALE <br> BUKU MINGGU INI</h2>
            <p class="text-red-100 text-lg mb-8 max-w-md">Dapatkan akses ke pengetahuan tanpa batas. Diskon hingga 50% untuk judul terpilih. Penawaran berakhir dalam:</p>
            
            <!-- Countdown Timer -->
            <div class="flex gap-4 mb-8">
                <div class="flex flex-col items-center">
                    <div class="w-16 h-16 bg-black/30 backdrop-blur-md rounded-xl flex items-center justify-center text-3xl font-black border border-white/20 shadow-inner">02</div>
                    <span class="text-xs font-bold text-red-200 mt-2 uppercase tracking-wider">Hari</span>
                </div>
                <div class="text-3xl font-black mt-3 text-red-200">:</div>
                <div class="flex flex-col items-center">
                    <div class="w-16 h-16 bg-black/30 backdrop-blur-md rounded-xl flex items-center justify-center text-3xl font-black border border-white/20 shadow-inner">14</div>
                    <span class="text-xs font-bold text-red-200 mt-2 uppercase tracking-wider">Jam</span>
                </div>
                <div class="text-3xl font-black mt-3 text-red-200">:</div>
                <div class="flex flex-col items-center">
                    <div class="w-16 h-16 bg-black/30 backdrop-blur-md rounded-xl flex items-center justify-center text-3xl font-black border border-white/20 shadow-inner">45</div>
                    <span class="text-xs font-bold text-red-200 mt-2 uppercase tracking-wider">Menit</span>
                </div>
            </div>
        </div>
        
        <!-- Book Preview -->
        <div class="w-full md:w-1/2 flex justify-center md:justify-end">
            <div class="bg-white rounded-2xl p-6 flex flex-col sm:flex-row gap-6 items-center shadow-2xl max-w-lg transform md:rotate-2 hover:rotate-0 transition-transform duration-500 text-left">
                <div class="w-32 sm:w-40 shrink-0 rounded-lg overflow-hidden shadow-md">
                    <img src="<?= $promoBook['gambar'] ?>" alt="<?= htmlspecialchars($promoBook['judul']) ?>" class="w-full h-auto object-cover">
                </div>
                <div class="flex flex-col">
                    <h3 class="font-bold text-[#1a2a3a] text-lg mb-2 leading-snug line-clamp-2"><?= htmlspecialchars($promoBook['judul']) ?></h3>
                    <p class="text-sm text-gray-500 mb-4"><?= htmlspecialchars($promoBook['penulis']) ?></p>
                    <div class="flex items-center gap-3 mb-4">
                        <span class="text-2xl font-black text-[#b30000]">Rp<?= number_format($promoPrice, 0, ',', '.') ?></span>
                        <del class="text-sm text-gray-400 font-bold">Rp<?= number_format($normalPrice, 0, ',', '.') ?></del>
                    </div>
                    <a href="<?= BASEURL ?>/buku/detail/<?= $promoBook['id'] ?>" class="w-full text-center px-4 py-3 bg-[#1a2a3a] text-white font-bold rounded-lg hover:bg-gray-800 transition-colors text-sm uppercase tracking-wider">
                        Beli Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Buku Terlaris Section (Editor's Pick) -->
<?php if (!empty($data['best_sellers'])): ?>
<section class="w-full bg-white py-16 px-4 flex justify-center">
    <div class="max-w-[1240px] w-full flex flex-col">
        <div class="flex justify-between items-end border-b border-gray-300 pb-2 mb-8">
            <h2 class="text-xl font-bold text-[#1a2a3a] tracking-wide uppercase">BUKU TERLARIS</h2>
            <a href="<?= BASEURL ?>/buku" class="text-sm font-semibold text-[#1a2a3a] hover:text-[#b30000] flex items-center">
                Lihat semua <span class="material-symbols-outlined !text-[16px] ml-1">arrow_forward</span>
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <?php foreach ($data['best_sellers'] as $b): ?>
                <a href="<?= BASEURL ?>/buku/detail/<?= $b['id'] ?>" class="book-card-container group flex flex-col h-full hover:shadow-xl transition-all duration-300 border border-gray-100 rounded-lg overflow-hidden bg-white hover:-translate-y-1">
                    <div class="ribbon-wrapper">
                        <div class="ribbon bg-amber-500 text-white font-bold">TERLARIS</div>
                    </div>
                    <div class="w-full aspect-[3/4] bg-gray-100 overflow-hidden relative p-4">
                        <img src="<?= $b['gambar'] ?>" alt="<?= htmlspecialchars($b['judul']) ?>" class="w-full h-full object-contain drop-shadow-md group-hover:scale-105 transition-transform duration-500"/>
                    </div>
                    <div class="p-4 flex flex-col flex-grow border-t border-gray-100">
                        <h3 class="font-bold text-[#1a2a3a] line-clamp-2 mb-2 group-hover:text-amber-600 transition-colors text-sm" title="<?= htmlspecialchars($b['judul']) ?>">
                            <?= htmlspecialchars($b['judul']) ?>
                        </h3>
                        <div class="mt-auto">
                            <p class="text-xs text-gray-500 mb-1"><?= htmlspecialchars($b['penulis']) ?></p>
                            <span class="text-lg font-black text-[#b30000]">Rp<?= number_format($b['harga'], 0, ',', '.') ?></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Buku Terbaru Section -->
<section class="w-full bg-[#f4f6f9] py-16 px-4 flex justify-center">
    <div class="max-w-[1240px] w-full flex flex-col">
        <!-- Section Header -->
        <div class="flex justify-between items-end border-b border-gray-300 pb-2 mb-8">
            <h2 class="text-xl font-bold text-[#1a2a3a] tracking-wide uppercase">BUKU TERBARU</h2>
            <a href="<?= BASEURL ?>/buku" class="text-sm font-semibold text-[#1a2a3a] hover:text-[#b30000] flex items-center">
                Lihat semua <span class="material-symbols-outlined !text-[16px] ml-1">arrow_forward</span>
            </a>
        </div>

        <!-- Books Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php foreach ($data['buku'] as $b): 
                // Simulate 20% discount for UI
                $originalPrice = $b['harga'] > 0 ? $b['harga'] / 0.8 : 0;
                $discountPrice = $b['harga'];
                $hasDiscount = $b['harga'] > 0;
            ?>
                <a href="<?= BASEURL ?>/buku/detail/<?= $b['id'] ?>" class="book-card-container group flex flex-col h-full hover:shadow-lg transition-shadow duration-300 border border-transparent hover:border-gray-200">
                    <!-- Ribbon -->
                    <?php if ($hasDiscount): ?>
                    <div class="ribbon-wrapper">
                        <div class="ribbon bg-[#cc0000]">DISKON 20%</div>
                    </div>
                    <?php elseif ($b['is_open_access']): ?>
                    <div class="ribbon-wrapper">
                        <div class="ribbon bg-[#10b981]">GRATIS</div>
                    </div>
                    <?php endif; ?>

                    <!-- Cover -->
                    <div class="w-full aspect-[3/4] bg-gray-200 overflow-hidden relative">
                        <img src="<?= $b['gambar'] ?>" alt="<?= htmlspecialchars($b['judul']) ?>" class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-500"/>
                    </div>
                    
                    <!-- Details -->
                    <div class="p-5 flex flex-col flex-grow bg-white">
                        <h3 class="book-title-classic line-clamp-3 mb-3 group-hover:text-[#b30000] transition-colors" title="<?= htmlspecialchars($b['judul']) ?>">
                            <?= htmlspecialchars($b['judul']) ?>
                        </h3>
                        
                        <div class="mt-auto">
                            <p class="text-[12px] text-gray-400 mb-2"><?= htmlspecialchars($b['kategori']) ?></p>
                            
                            <div class="flex items-baseline gap-2 mb-3">
                                <?php if ($hasDiscount): ?>
                                    <del class="text-[11px] text-[#cc0000] font-semibold">Rp<?= number_format($originalPrice, 2, ',', '.') ?></del>
                                <?php endif; ?>
                                <span class="text-[20px] font-bold text-[#1a2a3a]">Rp<?= number_format($discountPrice, 2, ',', '.') ?></span>
                            </div>
                            
                            <hr class="border-gray-200">
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    </div>
</section>

<!-- Panggung Penulis (Featured Authors) Section -->
<section class="w-full bg-white py-20 px-4 flex justify-center border-t border-gray-200 overflow-hidden">
    <div class="max-w-[1240px] w-full flex flex-col">
        <div class="flex justify-between items-end border-b border-gray-300 pb-2 mb-10">
            <h2 class="text-xl font-bold text-[#1a2a3a] tracking-wide uppercase">Penulis Bulan Ini</h2>
            <a href="#" class="text-sm font-semibold text-[#1a2a3a] hover:text-[#b30000] flex items-center">
                Lihat Semua Penulis <span class="material-symbols-outlined !text-[16px] ml-1">arrow_forward</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Author 1 -->
            <div class="bg-[#f8f9fa] rounded-2xl p-6 flex flex-col items-center text-center group hover:bg-[#1a2a3a] transition-colors duration-500 shadow-sm hover:shadow-xl">
                <div class="w-32 h-32 rounded-full border-4 border-white shadow-lg overflow-hidden mb-4 relative">
                    <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=256&q=80" alt="Prof. Dr. Ir. Yohanes" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-[#b30000]/20 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                </div>
                <h3 class="font-black text-[#1a2a3a] text-xl group-hover:text-white transition-colors mb-1">Prof. Dr. Ir. Yohanes, M.Sc.</h3>
                <p class="text-sm text-[#b30000] font-bold mb-4 group-hover:text-red-400 transition-colors">Pakar Rekayasa Perangkat Lunak</p>
                <p class="text-gray-500 text-sm mb-6 line-clamp-3 group-hover:text-gray-300 transition-colors">Telah menerbitkan lebih dari 15 jurnal internasional terindeks Scopus dan 4 buku referensi utama di bidang algoritma kecerdasan buatan.</p>
                <a href="#" class="px-6 py-2 rounded-full border-2 border-[#1a2a3a] text-[#1a2a3a] font-bold text-sm group-hover:border-white group-hover:text-white hover:bg-white hover:!text-[#1a2a3a] transition-all">
                    Lihat 4 Buku
                </a>
            </div>

            <!-- Author 2 -->
            <div class="bg-[#f8f9fa] rounded-2xl p-6 flex flex-col items-center text-center group hover:bg-[#1a2a3a] transition-colors duration-500 shadow-sm hover:shadow-xl relative md:-translate-y-4">
                <div class="absolute top-0 right-0 bg-[#b30000] text-white text-[10px] font-black px-3 py-1 uppercase rounded-bl-xl rounded-tr-2xl tracking-wider">Top Author</div>
                <div class="w-32 h-32 rounded-full border-4 border-white shadow-lg overflow-hidden mb-4 relative">
                    <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&auto=format&fit=crop&w=256&q=80" alt="Dr. Maria" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-[#b30000]/20 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                </div>
                <h3 class="font-black text-[#1a2a3a] text-xl group-hover:text-white transition-colors mb-1">Dr. Maria Setiawan, M.Hum.</h3>
                <p class="text-sm text-[#b30000] font-bold mb-4 group-hover:text-red-400 transition-colors">Peneliti Sastra & Budaya</p>
                <p class="text-gray-500 text-sm mb-6 line-clamp-3 group-hover:text-gray-300 transition-colors">Penulis buku "Semiotika Sastra Kontemporer" yang memenangkan penghargaan Buku Ajar Nasional Terbaik 2024.</p>
                <a href="#" class="px-6 py-2 rounded-full border-2 border-[#1a2a3a] text-[#1a2a3a] font-bold text-sm group-hover:border-white group-hover:text-white hover:bg-white hover:!text-[#1a2a3a] transition-all">
                    Lihat 2 Buku
                </a>
            </div>

            <!-- Author 3 -->
            <div class="bg-[#f8f9fa] rounded-2xl p-6 flex flex-col items-center text-center group hover:bg-[#1a2a3a] transition-colors duration-500 shadow-sm hover:shadow-xl">
                <div class="w-32 h-32 rounded-full border-4 border-white shadow-lg overflow-hidden mb-4 relative">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=256&q=80" alt="Dr. Albert" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-[#b30000]/20 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                </div>
                <h3 class="font-black text-[#1a2a3a] text-xl group-hover:text-white transition-colors mb-1">Dr. Albert Gunawan, M.M.</h3>
                <p class="text-sm text-[#b30000] font-bold mb-4 group-hover:text-red-400 transition-colors">Praktisi Ekonomi Manajerial</p>
                <p class="text-gray-500 text-sm mb-6 line-clamp-3 group-hover:text-gray-300 transition-colors">Membawa pengalaman lebih dari 20 tahun di industri korporasi multinasional ke dalam tulisan-tulisan ekonomi terapan yang mudah dipahami.</p>
                <a href="#" class="px-6 py-2 rounded-full border-2 border-[#1a2a3a] text-[#1a2a3a] font-bold text-sm group-hover:border-white group-hover:text-white hover:bg-white hover:!text-[#1a2a3a] transition-all">
                    Lihat 3 Buku
                </a>
            </div>
        </div>
    </div>
</section>
<!-- CTA Pengiriman Naskah -->
<section class="w-full relative overflow-hidden py-20 px-4 flex justify-center bg-[#1a2a3a]">
    <!-- Background Patterns -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-white rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-full h-1/2 bg-gradient-to-t from-[#b30000] to-transparent"></div>
    </div>
    
    <div class="max-w-[1000px] w-full relative z-10 flex flex-col md:flex-row items-center justify-between gap-10">
        <div class="text-center md:text-left text-white flex-1">
            <h2 class="text-3xl md:text-4xl font-black mb-4 leading-tight">Terbitkan Karya Anda Bersama Ma Chung Press</h2>
            <p class="text-gray-300 text-lg mb-8 max-w-xl">Bergabunglah dengan ratusan akademisi dan peneliti yang telah mempercayakan publikasi ilmiahnya kepada kami. Proses cepat, profesional, dan berdampak global.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                <a href="<?= BASEURL ?>/manuskrip" class="px-8 py-4 rounded-full bg-[#b30000] text-white font-bold text-lg hover:bg-red-800 transition-colors shadow-lg shadow-red-900/50 flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined">upload_file</span>
                    Kirim Naskah
                </a>
                <a href="<?= BASEURL ?>/halaman/syarat" class="px-8 py-4 rounded-full border border-gray-400 text-white font-bold text-lg hover:bg-white/10 transition-colors flex items-center justify-center">
                    Pelajari Syarat
                </a>
            </div>
        </div>
        <div class="hidden md:block w-[300px] shrink-0">
            <!-- Icon Illustration -->
            <div class="relative w-full aspect-square">
                <div class="absolute inset-0 bg-white/5 rounded-3xl rotate-6"></div>
                <div class="absolute inset-0 bg-white/10 rounded-3xl -rotate-3 backdrop-blur-sm border border-white/20 flex flex-col items-center justify-center text-white p-8">
                    <span class="material-symbols-outlined text-[80px] mb-4 text-[#b30000]">auto_stories</span>
                    <h3 class="font-bold text-xl text-center">Infrastruktur<br>Publikasi Modern</h3>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kabar Berita Section -->
<section class="w-full bg-white py-16 px-4 flex justify-center border-t border-gray-200">
    <div class="max-w-[1240px] w-full flex flex-col">
        <!-- Section Header -->
        <div class="flex justify-between items-end border-b border-gray-300 pb-2 mb-8">
            <h2 class="text-xl font-bold text-[#1a2a3a] tracking-wide uppercase">BERITA & ARTIKEL</h2>
            <a href="<?= BASEURL ?>/berita" class="text-sm font-semibold text-[#1a2a3a] hover:text-[#b30000] flex items-center">
                Semua Berita <span class="material-symbols-outlined !text-[16px] ml-1">arrow_forward</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php foreach ($data['berita'] as $n): ?>
                <a href="<?= BASEURL ?>/berita/detail/<?= $n['id'] ?>" class="group flex flex-col bg-white border border-gray-100 hover:shadow-md transition-shadow">
                    <div class="h-48 w-full overflow-hidden relative">
                        <img src="<?= $n['gambar'] ?>" alt="<?= htmlspecialchars($n['judul']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"/>
                        <div class="absolute top-0 left-0 bg-[#b30000] text-white text-[11px] font-bold px-3 py-1 uppercase">
                            <?= htmlspecialchars($n['kategori']) ?>
                        </div>
                    </div>
                    <div class="p-5 flex flex-col">
                        <h3 class="font-bold text-[#1a2a3a] text-[15px] leading-snug mb-2 group-hover:text-[#b30000] transition-colors line-clamp-2">
                            <?= htmlspecialchars($n['judul']) ?>
                        </h3>
                        <p class="text-[13px] text-gray-500 line-clamp-2 mb-4">
                            <?= htmlspecialchars(strip_tags($n['konten'])) ?>
                        </p>
                        <div class="text-[11px] text-gray-400 font-semibold uppercase mt-auto">
                            <?= date('d M Y', strtotime($n['tanggal'])) ?>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Jendela Multimedia / Video Profil -->
<section class="w-full bg-[#f4f6f9] py-20 px-4 flex justify-center border-t border-gray-200">
    <div class="max-w-[1240px] w-full flex flex-col md:flex-row gap-12 items-center">
        <!-- Video Container -->
        <div class="w-full md:w-3/5 rounded-2xl overflow-hidden shadow-2xl relative aspect-video bg-black group border border-gray-200">
            <!-- Thumbnail Image Placeholder (Simulating YouTube Cover) -->
            <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" alt="Video Cover" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity duration-500">
            
            <!-- Play Button Overlay -->
            <div class="absolute inset-0 flex items-center justify-center">
                <button class="w-20 h-20 bg-[#b30000] rounded-full flex items-center justify-center text-white shadow-lg hover:scale-110 hover:bg-red-800 transition-all duration-300 shadow-red-900/50" onclick="alert('Ini akan memutar video profil atau trailer buku dari YouTube.')">
                    <span class="material-symbols-outlined text-4xl ml-1">play_arrow</span>
                </button>
            </div>
            
            <!-- Video Info Overlay -->
            <div class="absolute bottom-0 left-0 w-full p-6 bg-gradient-to-t from-black/80 to-transparent">
                <span class="bg-white/20 backdrop-blur-md text-white text-xs font-bold px-2 py-1 rounded mb-2 inline-block">PROFIL PENERBIT</span>
                <h3 class="text-white font-bold text-xl drop-shadow-md">Menyelami Dapur Pacu Ma Chung Press</h3>
            </div>
        </div>
        
        <!-- Text Content -->
        <div class="w-full md:w-2/5 flex flex-col justify-center">
            <h2 class="text-3xl md:text-4xl font-black text-[#1a2a3a] leading-tight mb-6">Inovasi Melalui Literasi <span class="text-[#b30000]">Berkelanjutan</span></h2>
            <p class="text-gray-600 text-lg mb-6 leading-relaxed">Saksikan bagaimana Ma Chung Press bekerja sama dengan para akademisi untuk mengkurasi, menyunting, dan menerbitkan naskah-naskah transformatif yang siap mengubah peradaban.</p>
            
            <ul class="flex flex-col gap-4 mb-8">
                <li class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-[#b30000] bg-red-50 p-2 rounded-full">check_circle</span>
                    <span class="text-gray-700 font-medium">Fasilitas Cetak Mutakhir</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-[#b30000] bg-red-50 p-2 rounded-full">check_circle</span>
                    <span class="text-gray-700 font-medium">Distribusi Jaringan Global</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-[#b30000] bg-red-50 p-2 rounded-full">check_circle</span>
                    <span class="text-gray-700 font-medium">Dukungan HAKI (Hak Cipta) Penuh</span>
                </li>
            </ul>
            
            <a href="https://youtube.com" target="_blank" class="inline-flex items-center gap-2 text-[#1a2a3a] font-bold hover:text-[#b30000] transition-colors self-start group">
                <span class="border-b-2 border-[#1a2a3a] pb-1 group-hover:border-[#b30000] transition-colors">Tonton di YouTube Channel Kami</span>
                <span class="material-symbols-outlined transform group-hover:translate-x-1 transition-transform">arrow_forward</span>
            </a>
        </div>
    </div>
</section>

<!-- Impact Metrics Section -->
<section class="w-full bg-[#1a2a3a] py-16 px-4 flex justify-center text-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 32px 32px;"></div>
    <div class="max-w-[1240px] w-full relative z-10 grid grid-cols-2 md:grid-cols-4 gap-8 text-center divide-x divide-white/20">
        <div class="flex flex-col items-center justify-center">
            <span class="text-4xl md:text-5xl font-black text-[#b30000] mb-2">150+</span>
            <span class="text-sm md:text-base font-medium text-gray-300 uppercase tracking-widest">Karya Diterbitkan</span>
        </div>
        <div class="flex flex-col items-center justify-center">
            <span class="text-4xl md:text-5xl font-black text-[#b30000] mb-2">75+</span>
            <span class="text-sm md:text-base font-medium text-gray-300 uppercase tracking-widest">Penulis Aktif</span>
        </div>
        <div class="flex flex-col items-center justify-center">
            <span class="text-4xl md:text-5xl font-black text-[#b30000] mb-2">10k+</span>
            <span class="text-sm md:text-base font-medium text-gray-300 uppercase tracking-widest">Pembaca E-Book</span>
        </div>
        <div class="flex flex-col items-center justify-center border-r-0">
            <span class="text-4xl md:text-5xl font-black text-[#b30000] mb-2">50+</span>
            <span class="text-sm md:text-base font-medium text-gray-300 uppercase tracking-widest">Afiliasi Kampus</span>
        </div>
    </div>
</section>

<!-- Testimoni Akademik Section -->
<section class="w-full bg-[#f8f9fa] py-20 px-4 flex justify-center">
    <div class="max-w-[1000px] w-full flex flex-col items-center">
        <h2 class="text-2xl md:text-3xl font-black text-[#1a2a3a] mb-12 text-center">Apa Kata Civitas Akademika?</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 w-full">
            <!-- Testimoni 1 -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 relative">
                <span class="material-symbols-outlined absolute top-6 right-6 text-5xl text-gray-100">format_quote</span>
                <p class="text-gray-600 italic mb-6 relative z-10 leading-relaxed">"Proses penyuntingan di Ma Chung Press sangat ketat namun kolaboratif. Buku ajar saya selesai lebih cepat dari target dan hasil cetaknya setara dengan standar internasional."</p>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-gray-200 rounded-full overflow-hidden flex-shrink-0">
                        <img src="https://ui-avatars.com/api/?name=Budi+Santoso&background=1a2a3a&color=fff" alt="Prof. Budi" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h4 class="font-bold text-[#1a2a3a]">Prof. Dr. Budi Santoso, M.Sc.</h4>
                        <p class="text-xs text-gray-500">Guru Besar Fakultas Sains & Teknologi</p>
                    </div>
                </div>
            </div>
            
            <!-- Testimoni 2 -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 relative">
                <span class="material-symbols-outlined absolute top-6 right-6 text-5xl text-gray-100">format_quote</span>
                <p class="text-gray-600 italic mb-6 relative z-10 leading-relaxed">"Sangat terbantu dengan inisiatif Open Access dari Ma Chung Press. Monograf penelitian saya kini telah disitasi oleh banyak peneliti dari berbagai negara karena mudah diakses."</p>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-gray-200 rounded-full overflow-hidden flex-shrink-0">
                        <img src="https://ui-avatars.com/api/?name=Anita+Wijaya&background=b30000&color=fff" alt="Dr. Anita" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h4 class="font-bold text-[#1a2a3a]">Dr. Anita Wijaya, M.A.</h4>
                        <p class="text-xs text-gray-500">Dosen & Peneliti Sastra Inggris</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Credibility Banner (Logo Indeksasi) -->
<section class="w-full bg-white py-12 px-4 flex flex-col justify-center items-center border-t border-gray-200">
    <p class="text-sm text-gray-400 font-bold tracking-widest uppercase mb-8 text-center">Buku dan Jurnal Kami Terindeks Pada:</p>
    <div class="max-w-[1000px] w-full flex flex-wrap justify-center gap-10 md:gap-16 opacity-60 grayscale hover:grayscale-0 transition-all duration-500">
        <!-- Using text placeholders since we don't have local image logos, styling them to look like logos -->
        <div class="text-2xl font-black font-serif text-gray-800 flex items-center gap-2">
            <span class="material-symbols-outlined text-4xl text-blue-600">school</span> Google Scholar
        </div>
        <div class="text-2xl font-black text-gray-800 flex items-center gap-2 tracking-tighter">
            <span class="text-[#f15a24]">cross</span>ref
        </div>
        <div class="text-2xl font-black text-gray-800 flex items-center gap-2">
            <span class="text-blue-500">SINTA</span>
        </div>
        <div class="text-2xl font-bold text-gray-800 flex items-center gap-2 font-mono tracking-tight">
            <span class="text-orange-500">DOAJ</span>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="w-full bg-[#f4f6f9] py-20 px-4 flex justify-center border-t border-gray-200">
    <div class="max-w-[800px] w-full flex flex-col items-center">
        <h2 class="text-2xl md:text-3xl font-black text-[#1a2a3a] mb-10 text-center">Pertanyaan yang Sering Diajukan</h2>
        
        <div class="w-full flex flex-col gap-4">
            <!-- FAQ 1 -->
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <button onclick="this.nextElementSibling.classList.toggle('hidden'); this.querySelector('.icon').classList.toggle('rotate-180');" class="w-full px-6 py-4 flex justify-between items-center text-left hover:bg-gray-50 transition-colors focus:outline-none">
                    <span class="font-bold text-[#1a2a3a]">Apakah ada diskon khusus untuk mahasiswa Ma Chung?</span>
                    <span class="material-symbols-outlined icon transition-transform duration-300 text-gray-500">expand_more</span>
                </button>
                <div class="px-6 pb-4 hidden text-gray-600 text-sm leading-relaxed border-t border-gray-100 pt-4">
                    Tentu! Mahasiswa dan staf aktif Universitas Ma Chung mendapatkan potongan harga sebesar 20% untuk semua buku fisik dan akses gratis ke seluruh koleksi E-Book *Open Access*. Pastikan Anda mendaftar menggunakan *email* berdomain `@machung.ac.id`.
                </div>
            </div>
            
            <!-- FAQ 2 -->
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <button onclick="this.nextElementSibling.classList.toggle('hidden'); this.querySelector('.icon').classList.toggle('rotate-180');" class="w-full px-6 py-4 flex justify-between items-center text-left hover:bg-gray-50 transition-colors focus:outline-none">
                    <span class="font-bold text-[#1a2a3a]">Apakah saya akan mendapatkan versi PDF jika membeli buku fisik?</span>
                    <span class="material-symbols-outlined icon transition-transform duration-300 text-gray-500">expand_more</span>
                </button>
                <div class="px-6 pb-4 hidden text-gray-600 text-sm leading-relaxed border-t border-gray-100 pt-4">
                    Sesuai dengan kebijakan hak cipta dan perlindungan penulis, pembelian buku fisik tidak secara otomatis menyertakan versi PDF digital. Namun, beberapa judul tertentu memang dirilis secara hibrida (terdapat akses digital yang bisa dibaca melalui platform kami setelah pembelian).
                </div>
            </div>
            
            <!-- FAQ 3 -->
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <button onclick="this.nextElementSibling.classList.toggle('hidden'); this.querySelector('.icon').classList.toggle('rotate-180');" class="w-full px-6 py-4 flex justify-between items-center text-left hover:bg-gray-50 transition-colors focus:outline-none">
                    <span class="font-bold text-[#1a2a3a]">Berapa lama proses seleksi dan penerbitan naskah?</span>
                    <span class="material-symbols-outlined icon transition-transform duration-300 text-gray-500">expand_more</span>
                </button>
                <div class="px-6 pb-4 hidden text-gray-600 text-sm leading-relaxed border-t border-gray-100 pt-4">
                    Proses *peer-review* naskah akademik biasanya memakan waktu 4 hingga 8 minggu, tergantung pada kompleksitas materi dan ketersediaan peninjau (*reviewer*). Setelah disetujui, proses penyuntingan, pracetak, hingga pencetakan memakan waktu tambahan sekitar 3 hingga 5 minggu.
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Subscription Section -->
<section class="w-full bg-gradient-to-br from-[#1a2a3a] to-[#0f1922] py-20 px-4 flex justify-center text-white">
    <div class="max-w-[800px] w-full text-center flex flex-col items-center">
        <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center mb-6 backdrop-blur-md">
            <span class="material-symbols-outlined text-3xl text-blue-300">mail</span>
        </div>
        <h2 class="text-3xl font-black mb-4">Berlangganan Katalog & Promo Kami</h2>
        <p class="text-gray-400 mb-8 max-w-lg">Jadilah yang pertama tahu tentang rilis buku terbaru, jurnal *Open Access*, dan penawaran diskon khusus untuk civitas akademika.</p>
        
        <form class="w-full max-w-md flex flex-col sm:flex-row gap-2" onsubmit="event.preventDefault(); alert('Terima kasih telah berlangganan!');">
            <input type="email" placeholder="Masukkan alamat email Anda..." required
                class="flex-1 px-6 py-4 rounded-full bg-white/5 border border-white/10 text-white placeholder-gray-500 focus:outline-none focus:border-[#b30000] focus:bg-white/10 transition-all">
            <button type="submit" 
                class="px-8 py-4 rounded-full bg-[#b30000] text-white font-bold hover:bg-red-800 transition-colors shadow-lg shadow-red-900/50">
                Subscribe
            </button>
        </form>
        <p class="text-[11px] text-gray-500 mt-4">Kami menghargai privasi Anda. Tidak ada *spam*.</p>
    </div>
</section>
