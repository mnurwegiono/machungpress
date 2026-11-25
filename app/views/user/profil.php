<div class="max-w-[1200px] mx-auto px-4 md:px-8 py-8 md:py-12 w-full flex-grow">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Sidebar Navigation -->
        <aside class="lg:col-span-3 flex flex-col gap-6 lg:sticky lg:top-24">
            <!-- User Card -->
            <div class="bg-surface-light dark:bg-surface-dark rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 p-5 flex items-center gap-4">
                <?php
                    $userFotoUrl = ($data['user']['foto'] && $data['user']['foto'] !== 'default.png') ? $data['user']['foto'] : 'https://lh3.googleusercontent.com/aida-public/AB6AXuD64HE1RAQkHcRu5kYzck67RV08z7JY7ovjrF8YMoYfYZPaxrY0SUBvBLq56dZRz50CJyasr4yzxb7thyDgcoGoNbf_3gdBVUTmKuuSabIQQF33IxsQMiNneIWb_WnV2RvsX4CT_Q9fQsl0CBSFqKpUumNdtWDVnZr1CGnLZVuP5588q2ItXlu_RLzHHdjDrLRgjbvO4ZMvZg2Sum81xBet1fl9hFRmK4_Ia5jUAZHC01hiMeO-iJHX-aAi_Gihkn_ouY0Rd5fRM7E7';
                ?>
                <div class="size-14 rounded-full overflow-hidden bg-gray-100 shrink-0 border border-gray-200 dark:border-gray-700">
                    <img class="w-full h-full object-cover" id="sidebar-avatar" src="<?= $userFotoUrl ?>" alt="User profile picture"/>
                </div>
                <div class="flex flex-col overflow-hidden">
                    <h3 class="text-base font-bold truncate text-[#111318] dark:text-white"><?= htmlspecialchars($data['user']['nama']) ?></h3>
                    <p class="text-xs text-[#616f89] dark:text-gray-400">Peran: <span class="font-bold text-primary"><?= ($_SESSION['user_role'] === 'editor') ? 'Editor-in-Chief' : (($_SESSION['user_role'] === 'reviewer') ? 'Reviewer' : 'Penulis') ?></span></p>
                </div>
            </div>
            <!-- Menu -->
            <div class="bg-surface-light dark:bg-surface-dark rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden py-2">
                <nav class="flex flex-col">
                    <button onclick="switchTab('profile')" id="btn-profile" class="tab-btn flex items-center gap-3 px-5 py-3.5 bg-primary/10 border-l-4 border-primary text-primary transition-all text-left w-full">
                        <span class="material-symbols-outlined fill text-[22px]">person</span>
                        <span class="text-sm font-semibold">Profil Saya</span>
                    </button>
                    <!-- Tautan Afiliasi Eksternal -->
                    <a href="<?= BASEURL ?>/afiliasi" class="flex items-center gap-3 px-5 py-3.5 text-green-600 hover:bg-green-50 dark:hover:bg-green-900/10 border-l-4 border-transparent hover:border-green-500 transition-all text-left w-full">
                        <span class="material-symbols-outlined text-[22px]">campaign</span>
                        <span class="text-sm font-bold">Program Afiliasi (Cuan!)</span>
                    </a>
                    <?php if ($_SESSION['user_role'] === 'user'): ?>
                        <?php 
                            // Cek apakah user adalah author
                            $isAuthor = false;
                            require_once 'app/core/Database.php';
                            $db = new Database();
                            $db->query("SELECT id FROM books WHERE author_id = :id LIMIT 1");
                            $db->bind(':id', $_SESSION['user_id']);
                            if ($db->single()) {
                                $isAuthor = true;
                            }
                        ?>
                        <?php if ($isAuthor): ?>
                            <!-- Dasbor Penulis -->
                            <a href="<?= BASEURL ?>/royalti" class="flex items-center gap-3 px-5 py-3.5 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/10 border-l-4 border-transparent hover:border-blue-500 transition-all text-left w-full">
                                <span class="material-symbols-outlined text-[22px]">account_balance</span>
                                <span class="text-sm font-bold">Dasbor Penulis & Royalti</span>
                            </a>
                        <?php endif; ?>
                        <button onclick="switchTab('orders')" id="btn-orders" class="tab-btn flex items-center gap-3 px-5 py-3.5 text-[#616f89] dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800/50 hover:text-[#111318] dark:hover:text-white border-l-4 border-transparent transition-all text-left w-full">
                            <span class="material-symbols-outlined text-[22px]">receipt_long</span>
                            <span class="text-sm font-medium">Riwayat Pesanan</span>
                        </button>
                        <button onclick="switchTab('manuscripts')" id="btn-manuscripts" class="tab-btn flex items-center gap-3 px-5 py-3.5 text-[#616f89] dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800/50 hover:text-[#111318] dark:hover:text-white border-l-4 border-transparent transition-all text-left w-full">
                            <span class="material-symbols-outlined text-[22px]">cloud_upload</span>
                            <span class="text-sm font-medium">Pengajuan Manuskrip</span>
                        </button>
                    <?php elseif ($_SESSION['user_role'] === 'reviewer'): ?>
                        <button onclick="switchTab('reviewer-tasks')" id="btn-reviewer-tasks" class="tab-btn flex items-center gap-3 px-5 py-3.5 text-[#616f89] dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800/50 hover:text-[#111318] dark:hover:text-white border-l-4 border-transparent transition-all text-left w-full">
                            <span class="material-symbols-outlined text-[22px]">assignment</span>
                            <span class="text-sm font-semibold">Tugas Review Naskah</span>
                        </button>
                    <?php elseif ($_SESSION['user_role'] === 'editor'): ?>
                        <button onclick="switchTab('editor-manuscripts')" id="btn-editor-manuscripts" class="tab-btn flex items-center gap-3 px-5 py-3.5 text-[#616f89] dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800/50 hover:text-[#111318] dark:hover:text-white border-l-4 border-transparent transition-all text-left w-full">
                            <span class="material-symbols-outlined text-[22px]">edit_note</span>
                            <span class="text-sm font-semibold">Kelola Semua Manuskrip</span>
                        </button>
                    <?php endif; ?>
                    <hr class="my-2 border-gray-100 dark:border-gray-800"/>
                    <a class="flex items-center gap-3 px-5 py-3.5 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/10 border-l-4 border-transparent transition-all w-full" href="<?= BASEURL ?>/user/logout">
                        <span class="material-symbols-outlined text-[22px]">logout</span>
                        <span class="text-sm font-medium">Keluar</span>
                    </a>
                </nav>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="lg:col-span-9 flex flex-col gap-6 w-full">
            <?php if (isset($_SESSION['flash'])): ?>
                <div class="p-4 rounded-xl font-bold flex items-center gap-2 <?= $_SESSION['flash']['type'] === 'success' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300' : 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300' ?>">
                    <span class="material-symbols-outlined"><?= $_SESSION['flash']['type'] === 'success' ? 'check_circle' : 'error' ?></span>
                    <span><?= $_SESSION['flash']['message'] ?></span>
                    <?php unset($_SESSION['flash']); ?>
                </div>
            <?php endif; ?>

            <!-- TAB: Profile Saya -->
            <div id="tab-profile" class="tab-content bg-surface-light dark:bg-surface-dark rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 p-6 md:p-8">
                <div class="mb-8 border-b border-gray-100 dark:border-gray-800 pb-6 flex justify-between items-start flex-col sm:flex-row gap-4">
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold text-[#111318] dark:text-white mb-3">Profil Saya</h1>
                        <p class="text-[#616f89] dark:text-gray-400 text-sm md:text-base max-w-2xl">Kelola informasi profil Anda untuk mengontrol, melindungi dan mengamankan akun.</p>
                    </div>
                    <a href="<?= BASEURL ?>/afiliasi" class="bg-gradient-to-r from-green-500 to-emerald-600 text-white px-4 py-2 rounded-lg text-sm font-bold shadow hover:scale-105 transition-transform flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">payments</span>
                        Cek Saldo Afiliasi
                    </a>
                </div>
                <form action="<?= BASEURL ?>/user/update" method="POST" enctype="multipart/form-data" class="flex flex-col gap-8">
                        <?= Csrf::getInputField() ?>
                    <!-- Photo Section -->
                    <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                        <div class="relative group cursor-pointer shrink-0">
                            <div class="size-24 md:size-28 rounded-full overflow-hidden border-4 border-background-light dark:border-gray-700 shadow-md">
                                <img id="profile-photo-preview" class="w-full h-full object-cover" src="<?= $userFotoUrl ?>" alt="User avatar image"/>
                            </div>
                            <label class="absolute inset-0 bg-black/40 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity backdrop-blur-[1px] cursor-pointer">
                                <span class="material-symbols-outlined text-white">edit</span>
                                <input name="foto" type="file" accept="image/*" class="hidden" onchange="previewImage(event)"/>
                            </label>
                        </div>
                        <div class="flex flex-col gap-2">
                            <h3 class="text-base font-bold text-[#111318] dark:text-white">Foto Profil</h3>
                            <p class="text-xs text-[#616f89] dark:text-gray-400 max-w-sm">Ukuran gambar maksimum 2MB. Format file yang diperbolehkan: .JPG, .JPEG, .PNG.</p>
                        </div>
                    </div>

                    <!-- Input Fields -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-semibold text-[#111318] dark:text-gray-200">Nama Lengkap</label>
                            <input required name="nama" value="<?= htmlspecialchars($data['user']['nama']) ?>" class="form-input w-full rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-[#111318] dark:text-white px-4 h-12 focus:ring-2 focus:ring-primary focus:border-transparent transition-all" type="text"/>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-semibold text-[#616f89] dark:text-gray-400">Alamat Email (Tidak dapat diubah)</label>
                            <input disabled value="<?= htmlspecialchars($data['user']['email']) ?>" class="form-input w-full rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-100 dark:bg-gray-950 text-gray-500 px-4 h-12" type="email"/>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-semibold text-[#111318] dark:text-gray-200">Nomor Telepon</label>
                            <input name="telepon" value="<?= htmlspecialchars($data['user']['telepon'] ?? '') ?>" class="form-input w-full rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-[#111318] dark:text-white px-4 h-12 focus:ring-2 focus:ring-primary focus:border-transparent transition-all" placeholder="Contoh: 08123456789" type="text"/>
                        </div>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-semibold text-[#111318] dark:text-gray-200">Alamat Lengkap Pengiriman</label>
                        <textarea name="alamat" rows="3" class="form-textarea w-full rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-[#111318] dark:text-white p-4 focus:ring-2 focus:ring-primary focus:border-transparent transition-all" placeholder="Masukkan alamat lengkap Anda untuk pengiriman..."><?= htmlspecialchars($data['user']['alamat'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="w-fit bg-primary hover:bg-primary-dark text-white font-bold h-12 px-8 rounded-lg shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2">
                        <span>Simpan Perubahan</span>
                    </button>
                </form>
            </div>

            <!-- TAB: Riwayat Pesanan -->
            <div id="tab-orders" class="tab-content hidden bg-surface-light dark:bg-surface-dark rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 p-6 md:p-8">
                <div class="mb-8 border-b border-gray-100 dark:border-gray-800 pb-6">
                    <h1 class="text-2xl md:text-3xl font-bold text-[#111318] dark:text-white mb-3">Riwayat Pesanan</h1>
                    <p class="text-[#616f89] dark:text-gray-400 text-sm md:text-base">Daftar transaksi pembelian buku Anda di Ma Chung Press.</p>
                </div>

                <?php if (empty($data['pesanan'])): ?>
                    <div class="text-center py-12">
                        <span class="material-symbols-outlined !text-5xl text-gray-300 mb-2">receipt_long</span>
                        <p class="text-gray-500 dark:text-gray-400">Belum ada riwayat pesanan.</p>
                    </div>
                <?php else: ?>
                    <div class="flex flex-col gap-6">
                        <?php foreach ($data['pesanan'] as $p): ?>
                            <div class="border border-gray-200 dark:border-gray-700 rounded-xl p-5 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 hover:shadow-sm transition-shadow">
                                <div class="flex flex-col gap-1">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-primary"><?= $p['invoice'] ?></span>
                                        <span class="text-xs text-gray-400"><?= date('d F Y H:i', strtotime($p['created_at'])) ?></span>
                                    </div>
                                    <p class="text-sm font-semibold text-gray-700 dark:text-gray-300">Total: Rp <?= number_format($p['total'], 0, ',', '.') ?></p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Metode: <?= $p['metode_pembayaran'] ?></p>
                                    <?php if (!empty($p['resi_pengiriman'])): ?>
                                        <p class="text-xs text-blue-600 dark:text-blue-400 font-bold mt-1">Resi: <?= htmlspecialchars($p['resi_pengiriman']) ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="flex items-center gap-4 self-stretch sm:self-auto justify-between">
                                    <?php if ($p['status_pembayaran'] === 'Belum Bayar'): ?>
                                        <a href="<?= BASEURL ?>/user/payment_gateway/<?= $p['id'] ?>" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-primary hover:bg-primary-dark text-white shadow-sm transition-all flex items-center justify-center">
                                            Bayar Sekarang
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= BASEURL ?>/user/invoice/<?= $p['id'] ?>" target="_blank" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 border border-gray-200 dark:border-gray-700 shadow-sm transition-all flex items-center gap-1">
                                            <span class="material-symbols-outlined !text-[14px]">print</span>
                                            Cetak
                                        </a>
                                    <?php endif; ?>
                                    <span class="px-3 py-1 rounded-full text-xs font-bold 
                                        <?= $p['status_pembayaran'] === 'Sudah Bayar' ? 'bg-green-100 text-green-700 dark:bg-green-950/40 dark:text-green-300' : ($p['status_pembayaran'] === 'Menunggu Konfirmasi' ? 'bg-orange-100 text-orange-700 dark:bg-orange-950/40 dark:text-orange-300' : 'bg-yellow-100 text-yellow-700 dark:bg-yellow-950/40 dark:text-yellow-300') ?>">
                                        <?= $p['status_pembayaran'] ?>
                                    </span>
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300">
                                        <?= $p['status_pesanan'] ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- TAB: Pengajuan Manuskrip -->
            <div id="tab-manuscripts" class="tab-content hidden bg-surface-light dark:bg-surface-dark rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 p-6 md:p-8">
                <div class="mb-8 border-b border-gray-100 dark:border-gray-800 pb-6">
                    <h1 class="text-2xl md:text-3xl font-bold text-[#111318] dark:text-white mb-3">Pengajuan Manuskrip Saya</h1>
                    <p class="text-[#616f89] dark:text-gray-400 text-sm md:text-base">Daftar naskah buku atau monograf yang telah Anda ajukan untuk penerbitan.</p>
                </div>

                <?php if (empty($data['manuskrip'])): ?>
                    <div class="text-center py-12">
                        <span class="material-symbols-outlined !text-5xl text-gray-300 mb-2">cloud_upload</span>
                        <p class="text-gray-500 dark:text-gray-400">Belum ada pengajuan manuskrip.</p>
                        <a href="<?= BASEURL ?>/manuskrip" class="mt-4 inline-block bg-primary text-white text-sm font-bold px-4 py-2 rounded-lg hover:bg-primary-dark transition-all">Ajukan Sekarang</a>
                    </div>
                <?php else: ?>
                    <div class="flex flex-col gap-6">
                        <?php foreach ($data['manuskrip'] as $m): ?>
                            <div onclick="openManuscriptModal(<?= $m['id'] ?>)" class="border border-gray-200 dark:border-gray-700 rounded-xl p-5 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 hover:shadow-md cursor-pointer hover:border-primary transition-all">
                                <div class="flex flex-col gap-1">
                                    <h4 class="font-bold text-gray-800 dark:text-white text-base"><?= htmlspecialchars($m['judul']) ?></h4>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Kategori: <?= htmlspecialchars($m['kategori']) ?> • Diajukan: <?= date('d F Y', strtotime($m['created_at'])) ?></p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-bold 
                                    <?= $m['status'] === 'Diterima' ? 'bg-green-100 text-green-700 dark:bg-green-950/40 dark:text-green-300' : ($m['status'] === 'Ditolak' ? 'bg-red-100 text-red-700 dark:bg-red-950/40 dark:text-red-300' : 'bg-yellow-100 text-yellow-700 dark:bg-yellow-950/40 dark:text-yellow-300') ?>">
                                    <?= htmlspecialchars($m['status']) ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- TAB: Tugas Reviewer (Hanya Reviewer) -->
            <?php if ($_SESSION['user_role'] === 'reviewer'): ?>
                <div id="tab-reviewer-tasks" class="tab-content hidden bg-surface-light dark:bg-surface-dark rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 p-6 md:p-8">
                    <div class="mb-8 border-b border-gray-100 dark:border-gray-800 pb-6">
                        <h1 class="text-2xl md:text-3xl font-bold text-[#111318] dark:text-white mb-3">Tugas Review Naskah</h1>
                        <p class="text-[#616f89] dark:text-gray-400 text-sm md:text-base">Daftar naskah dari penulis lain yang sedang dalam tahap penelaahan sejawat dan ditugaskan kepada Anda.</p>
                    </div>

                    <?php if (empty($data['reviewer_tasks'])): ?>
                        <div class="text-center py-12">
                            <span class="material-symbols-outlined !text-5xl text-gray-300 mb-2">assignment</span>
                            <p class="text-gray-500 dark:text-gray-400">Tidak ada naskah yang memerlukan review saat ini.</p>
                        </div>
                    <?php else: ?>
                        <div class="flex flex-col gap-6">
                            <?php foreach ($data['reviewer_tasks'] as $m): ?>
                                <div onclick="openReviewSubmitModal(<?= $m['id'] ?>, '<?= htmlspecialchars(addslashes($m['judul'])) ?>', '<?= htmlspecialchars($m['kategori']) ?>', '<?= htmlspecialchars($m['nama_penulis']) ?>', '<?= htmlspecialchars(addslashes($m['file_naskah'])) ?>')" class="border border-gray-200 dark:border-gray-700 rounded-xl p-5 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 hover:shadow-md cursor-pointer hover:border-primary transition-all">
                                    <div class="flex flex-col gap-1">
                                        <h4 class="font-bold text-gray-800 dark:text-white text-base"><?= htmlspecialchars($m['judul']) ?></h4>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Penulis: <?= htmlspecialchars($m['nama_penulis']) ?> • Kategori: <?= htmlspecialchars($m['kategori']) ?> • Diajukan: <?= date('d F Y', strtotime($m['created_at'])) ?></p>
                                    </div>
                                    <span class="px-3 py-1.5 rounded-lg text-xs font-bold bg-primary hover:bg-primary-dark text-white shadow-sm transition-all flex items-center gap-1">
                                        <span class="material-symbols-outlined !text-sm">rate_review</span> Tulis Ulasan
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- TAB: Kelola Semua Manuskrip (Editor Only) -->
            <?php if ($_SESSION['user_role'] === 'editor'): ?>
                <div id="tab-editor-manuscripts" class="tab-content hidden bg-surface-light dark:bg-surface-dark rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 p-6 md:p-8">
                    <div class="mb-8 border-b border-gray-100 dark:border-gray-800 pb-6">
                        <h1 class="text-2xl md:text-3xl font-bold text-[#111318] dark:text-white mb-3 flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">edit_note</span>
                            Kelola Semua Manuskrip
                        </h1>
                        <p class="text-[#616f89] dark:text-gray-400 text-sm md:text-base">Tinjau seluruh pengajuan naskah dari para penulis, baca masukan reviewer, dan ambil keputusan editorial resmi.</p>
                    </div>

                    <?php if (empty($data['editor_manuscripts'])): ?>
                        <div class="text-center py-12">
                            <span class="material-symbols-outlined !text-5xl text-gray-300 mb-2">edit_note</span>
                            <p class="text-gray-500 dark:text-gray-400">Belum ada pengajuan manuskrip di sistem.</p>
                        </div>
                    <?php else: ?>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left">
                                <thead>
                                    <tr class="border-b-2 border-gray-200 dark:border-gray-700 text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        <th class="py-3 px-4 font-semibold">No</th>
                                        <th class="py-3 px-4 font-semibold">Judul Naskah</th>
                                        <th class="py-3 px-4 font-semibold">Penulis</th>
                                        <th class="py-3 px-4 font-semibold">Kategori</th>
                                        <th class="py-3 px-4 font-semibold">Status</th>
                                        <th class="py-3 px-4 font-semibold text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                    <?php $no = 1; foreach ($data['editor_manuscripts'] as $em): ?>
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/30 transition-colors">
                                            <td class="py-4 px-4 text-gray-500 dark:text-gray-400 font-mono text-xs"><?= $no++ ?></td>
                                            <td class="py-4 px-4">
                                                <span class="font-bold text-[#111318] dark:text-white text-sm"><?= htmlspecialchars($em['judul']) ?></span>
                                                <br/>
                                                <span class="text-[10px] text-gray-400 dark:text-gray-500"><?= date('d M Y', strtotime($em['created_at'])) ?></span>
                                            </td>
                                            <td class="py-4 px-4 text-gray-600 dark:text-gray-300 text-xs font-medium"><?= htmlspecialchars($em['nama_penulis']) ?></td>
                                            <td class="py-4 px-4 text-gray-500 dark:text-gray-400 text-xs"><?= htmlspecialchars($em['kategori']) ?></td>
                                            <td class="py-4 px-4">
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold
                                                    <?= $em['status'] === 'Diterima' ? 'bg-green-100 text-green-700 dark:bg-green-950/40 dark:text-green-300' : ($em['status'] === 'Ditolak' ? 'bg-red-100 text-red-700 dark:bg-red-950/40 dark:text-red-300' : ($em['status'] === 'Perlu Revisi' ? 'bg-orange-100 text-orange-700 dark:bg-orange-950/40 dark:text-orange-300' : ($em['status'] === 'Dalam Review' ? 'bg-blue-100 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300' : 'bg-yellow-100 text-yellow-700 dark:bg-yellow-950/40 dark:text-yellow-300'))) ?>">
                                                    <?= htmlspecialchars($em['status']) ?>
                                                </span>
                                            </td>
                                            <td class="py-4 px-4 text-center">
                                                <button onclick="openEditorDecisionModal(<?= $em['id'] ?>)" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-primary hover:bg-primary-dark text-white shadow-sm transition-all">
                                                    <span class="material-symbols-outlined !text-sm">gavel</span>
                                                    Tinjau & Putuskan
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function switchTab(tabName) {
        // Hide all tabs
        document.querySelectorAll('.tab-content').forEach(tab => {
            tab.classList.add('hidden');
        });
        
        // Remove active class from buttons
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.className = "tab-btn flex items-center gap-3 px-5 py-3.5 text-[#616f89] dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800/50 hover:text-[#111318] dark:hover:text-white border-l-4 border-transparent transition-all text-left w-full";
        });

        // Show active tab
        document.getElementById('tab-' + tabName).classList.remove('hidden');

        // Set active button styles
        let activeBtn = document.getElementById('btn-' + tabName);
        activeBtn.className = "tab-btn flex items-center gap-3 px-5 py-3.5 bg-primary/10 border-l-4 border-primary text-primary transition-all text-left w-full";
    }

    function previewImage(event) {
        let reader = new FileReader();
        reader.onload = function(){
            let output = document.getElementById('profile-photo-preview');
            output.src = reader.result;
            let sidebar = document.getElementById('sidebar-avatar');
            if (sidebar) {
                sidebar.src = reader.result;
            }
        }
        reader.readAsDataURL(event.target.files[0]);
    }

    function openPaymentModal(orderId, invoice, total) {
        document.getElementById('modal-invoice').innerText = invoice;
        document.getElementById('modal-total').innerText = 'Rp ' + total;
        document.getElementById('modal-order-id').value = orderId;
        document.getElementById('payment-form').action = '<?= BASEURL ?>/user/upload_bukti';
        document.getElementById('payment-modal').classList.remove('hidden');
    }

    function closePaymentModal() {
        document.getElementById('payment-modal').classList.add('hidden');
    }

    function openManuscriptModal(id) {
        fetch('<?= BASEURL ?>/manuskrip/detail/' + id)
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success') {
                    const m = res.data;
                    const reviews = res.reviews;
                    
                    document.getElementById('m-modal-id-rev').value = m.id;
                    
                    document.getElementById('m-modal-title').innerText = m.judul;
                    document.getElementById('m-modal-category').innerText = m.kategori;
                    document.getElementById('m-modal-author').innerText = m.nama_penulis;
                    document.getElementById('m-modal-email').innerText = m.email;
                    
                    let statusBadge = document.getElementById('m-modal-status');
                    statusBadge.innerText = m.status;
                    statusBadge.className = 'px-3 py-1 rounded-full text-xs font-bold ' + 
                        (m.status === 'Diterima' ? 'bg-green-100 text-green-800 dark:bg-green-950/40 dark:text-green-300' : 
                        (m.status === 'Ditolak' ? 'bg-red-100 text-red-800 dark:bg-red-950/40 dark:text-red-300' : 
                        (m.status === 'Perlu Revisi' ? 'bg-orange-100 text-orange-800 dark:bg-orange-950/40 dark:text-orange-300' :
                        'bg-yellow-100 text-yellow-800 dark:bg-yellow-950/40 dark:text-yellow-300')));

                    // Render reviews list
                    const reviewsContainer = document.getElementById('reviews-list-container');
                    reviewsContainer.innerHTML = '';
                    if (reviews.length === 0) {
                        reviewsContainer.innerHTML = '<p class="text-xs text-gray-400 dark:text-gray-500 italic py-4 text-center">Belum ada catatan dari reviewer sejawat.</p>';
                    } else {
                        reviews.forEach(r => {
                            let recClass = r.rekomendasi === 'Terima' ? 'bg-green-100 text-green-800 dark:bg-green-950/30 dark:text-green-300' : (r.rekomendasi === 'Tolak' ? 'bg-red-100 text-red-800 dark:bg-red-950/30 dark:text-red-300' : 'bg-orange-100 text-orange-850 dark:bg-orange-950/30 dark:text-orange-300');
                            reviewsContainer.innerHTML += `
                                <div class="bg-gray-50 dark:bg-gray-800/50 border border-gray-150 dark:border-gray-800 p-3 rounded-lg flex flex-col gap-1.5 text-xs">
                                    <div class="flex justify-between items-center">
                                        <span class="font-bold text-[#111318] dark:text-white">${r.reviewer_nama}</span>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold ${recClass}">${r.rekomendasi}</span>
                                    </div>
                                    <p class="text-gray-500 dark:text-gray-400 leading-relaxed">${r.catatan}</p>
                                    <div class="flex justify-between items-center text-[10px] text-gray-400 dark:text-gray-500 font-semibold mt-1">
                                        <span>Rating: ${'★'.repeat(r.rating)}${'☆'.repeat(5-r.rating)}</span>
                                        <span>${new Date(r.created_at).toLocaleDateString('id-ID')}</span>
                                    </div>
                                </div>
                            `;
                        });
                    }

                    // Render editor comments
                    document.getElementById('editor-notes-display').innerText = m.editor_notes ? m.editor_notes : 'Belum ada catatan evaluasi dari editor.';

                    // Toggle revision form upload based on status
                    if (m.status === 'Perlu Revisi') {
                        document.getElementById('revision-upload-section').classList.remove('hidden');
                    } else {
                        document.getElementById('revision-upload-section').classList.add('hidden');
                    }
                    
                    // Show file revisi info if uploaded
                    if (m.file_revisi) {
                        document.getElementById('revision-file-info').innerHTML = `
                            <div class="flex items-center gap-2.5 p-3 bg-blue-50/50 dark:bg-blue-950/10 border border-blue-100 dark:border-blue-900/50 rounded-lg text-xs mt-3">
                                <span class="material-symbols-outlined text-blue-500">article</span>
                                <div class="flex-grow truncate">
                                    <span class="font-bold text-slate-700 dark:text-slate-200">File Revisi Terkirim:</span><br/>
                                    <a href="<?= BASEURL ?>/public/uploads/${m.file_revisi}" target="_blank" class="text-primary hover:underline font-semibold">${m.file_revisi}</a>
                                </div>
                            </div>
                        `;
                    } else {
                        document.getElementById('revision-file-info').innerHTML = '';
                    }

                    // Update timeline step highlights
                    updateTimelineUI(m.status);

                    document.getElementById('manuscript-modal').classList.remove('hidden');
                }
            });
    }

    function updateTimelineUI(status) {
        const iconDefault = 'size-8 rounded-full bg-slate-200 dark:bg-gray-800 text-gray-500 dark:text-gray-400 flex items-center justify-center shrink-0 shadow-sm';
        const iconDone = 'size-8 rounded-full bg-green-500 text-white flex items-center justify-center shrink-0 shadow-sm';
        const iconActive = 'size-8 rounded-full bg-primary text-white flex items-center justify-center shrink-0 shadow-sm animate-pulse';
        const iconRejected = 'size-8 rounded-full bg-red-500 text-white flex items-center justify-center shrink-0 shadow-sm';
        const iconRevision = 'size-8 rounded-full bg-orange-500 text-white flex items-center justify-center shrink-0 shadow-sm animate-pulse';

        // Reset all steps to default
        document.getElementById('step-submit').className = 'flex gap-4 items-start relative z-10 opacity-50';
        document.getElementById('step-review').className = 'flex gap-4 items-start relative z-10 opacity-50';
        document.getElementById('step-decision').className = 'flex gap-4 items-start relative z-10 opacity-50';
        document.getElementById('step-review-icon').className = iconDefault;
        document.getElementById('step-review-icon').innerHTML = '<span class="material-symbols-outlined text-sm">rate_review</span>';
        document.getElementById('step-decision-icon').className = iconDefault;
        document.getElementById('step-decision-icon').innerHTML = '<span class="material-symbols-outlined text-sm">gavel</span>';

        // Step 1: Submit - always completed
        document.getElementById('step-submit').className = 'flex gap-4 items-start relative z-10 opacity-100';
        document.getElementById('step-submit-icon').className = iconDone;
        document.getElementById('step-submit-icon').innerHTML = '<span class="material-symbols-outlined text-sm">check</span>';

        if (status === 'Pending') {
            // Only submit is done, rest is waiting
            return;
        }

        if (status === 'Dalam Review') {
            // Step 2 is active (currently in review)
            document.getElementById('step-review').className = 'flex gap-4 items-start relative z-10 opacity-100';
            document.getElementById('step-review-icon').className = iconActive;
            document.getElementById('step-review-icon').innerHTML = '<span class="material-symbols-outlined text-sm">rate_review</span>';
            return;
        }

        if (status === 'Perlu Revisi') {
            // Step 2 is active with revision needed
            document.getElementById('step-review').className = 'flex gap-4 items-start relative z-10 opacity-100';
            document.getElementById('step-review-icon').className = iconRevision;
            document.getElementById('step-review-icon').innerHTML = '<span class="material-symbols-outlined text-sm">edit_note</span>';
            return;
        }

        if (status === 'Diterima') {
            // Step 2 done, Step 3 accepted (green)
            document.getElementById('step-review').className = 'flex gap-4 items-start relative z-10 opacity-100';
            document.getElementById('step-review-icon').className = iconDone;
            document.getElementById('step-review-icon').innerHTML = '<span class="material-symbols-outlined text-sm">check</span>';
            document.getElementById('step-decision').className = 'flex gap-4 items-start relative z-10 opacity-100';
            document.getElementById('step-decision-icon').className = iconDone;
            document.getElementById('step-decision-icon').innerHTML = '<span class="material-symbols-outlined text-sm">check_circle</span>';
            return;
        }

        if (status === 'Ditolak') {
            // Step 2 done, Step 3 rejected (red)
            document.getElementById('step-review').className = 'flex gap-4 items-start relative z-10 opacity-100';
            document.getElementById('step-review-icon').className = iconDone;
            document.getElementById('step-review-icon').innerHTML = '<span class="material-symbols-outlined text-sm">check</span>';
            document.getElementById('step-decision').className = 'flex gap-4 items-start relative z-10 opacity-100';
            document.getElementById('step-decision-icon').className = iconRejected;
            document.getElementById('step-decision-icon').innerHTML = '<span class="material-symbols-outlined text-sm">close</span>';
            return;
        }
    }

    function closeManuscriptModal() {
        document.getElementById('manuscript-modal').classList.add('hidden');
    }

    function openReviewSubmitModal(id, title, category, author, fileNaskah) {
        document.getElementById('rev-modal-id').value = id;
        document.getElementById('rev-modal-title').innerText = title;
        document.getElementById('rev-modal-category').innerText = category;
        document.getElementById('rev-modal-author').innerText = author;
        
        let downloadLink = document.getElementById('rev-modal-download');
        downloadLink.href = '<?= BASEURL ?>/public/uploads/' + fileNaskah;
        downloadLink.innerText = 'Unduh Berkas Naskah Utama (' + fileNaskah.split('.').pop().toUpperCase() + ')';
        
        document.getElementById('reviewer-submit-modal').classList.remove('hidden');
    }

    function closeReviewSubmitModal() {
        document.getElementById('reviewer-submit-modal').classList.add('hidden');
    }

    function openEditorDecisionModal(id) {
        // Fetch manuscript detail + reviews via API
        fetch('<?= BASEURL ?>/manuskrip/detail/' + id)
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success') {
                    const m = res.data;
                    const reviews = res.reviews;

                    document.getElementById('ed-modal-id').value = m.id;
                    document.getElementById('ed-modal-title').innerText = m.judul;
                    document.getElementById('ed-modal-author').innerText = m.nama_penulis;
                    document.getElementById('ed-modal-email').innerText = m.email;
                    document.getElementById('ed-modal-category').innerText = m.kategori;
                    document.getElementById('ed-modal-abstrak').innerText = m.abstrak || 'Tidak ada abstrak.';

                    // Set download link
                    let dlLink = document.getElementById('ed-modal-download');
                    if (m.file_naskah) {
                        dlLink.href = '<?= BASEURL ?>/public/uploads/' + m.file_naskah;
                        dlLink.innerText = 'Unduh Naskah (' + m.file_naskah.split('.').pop().toUpperCase() + ')';
                        dlLink.parentElement.classList.remove('hidden');
                    } else {
                        dlLink.parentElement.classList.add('hidden');
                    }

                    // Set revision file link
                    let revLink = document.getElementById('ed-modal-revision');
                    if (m.file_revisi) {
                        revLink.href = '<?= BASEURL ?>/public/uploads/' + m.file_revisi;
                        revLink.innerText = 'Unduh Revisi (' + m.file_revisi.split('.').pop().toUpperCase() + ')';
                        revLink.parentElement.classList.remove('hidden');
                    } else {
                        revLink.parentElement.classList.add('hidden');
                    }

                    // Status badge
                    let statusBadge = document.getElementById('ed-modal-status');
                    statusBadge.innerText = m.status;
                    statusBadge.className = 'px-3 py-1 rounded-full text-xs font-bold ' +
                        (m.status === 'Diterima' ? 'bg-green-100 text-green-800 dark:bg-green-950/40 dark:text-green-300' :
                        (m.status === 'Ditolak' ? 'bg-red-100 text-red-800 dark:bg-red-950/40 dark:text-red-300' :
                        (m.status === 'Perlu Revisi' ? 'bg-orange-100 text-orange-800 dark:bg-orange-950/40 dark:text-orange-300' :
                        (m.status === 'Dalam Review' ? 'bg-blue-100 text-blue-800 dark:bg-blue-950/40 dark:text-blue-300' :
                        'bg-yellow-100 text-yellow-800 dark:bg-yellow-950/40 dark:text-yellow-300'))));

                    // Set current status in select
                    let statusSelect = document.getElementById('ed-status-select');
                    statusSelect.value = m.status || 'Dalam Review';

                    // Pre-fill editor notes
                    document.getElementById('ed-notes-textarea').value = m.editor_notes || '';

                    // Render reviews feed
                    const reviewsContainer = document.getElementById('ed-reviews-list');
                    reviewsContainer.innerHTML = '';
                    if (reviews.length === 0) {
                        reviewsContainer.innerHTML = '<p class="text-xs text-gray-400 dark:text-gray-500 italic py-6 text-center">Belum ada ulasan dari reviewer sejawat untuk naskah ini.</p>';
                    } else {
                        reviews.forEach(r => {
                            let recClass = r.rekomendasi === 'Terima' ? 'bg-green-100 text-green-800 dark:bg-green-950/30 dark:text-green-300' : (r.rekomendasi === 'Tolak' ? 'bg-red-100 text-red-800 dark:bg-red-950/30 dark:text-red-300' : 'bg-orange-100 text-orange-800 dark:bg-orange-950/30 dark:text-orange-300');
                            reviewsContainer.innerHTML += `
                                <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 p-3.5 rounded-lg flex flex-col gap-1.5 text-xs">
                                    <div class="flex justify-between items-center">
                                        <span class="font-bold text-[#111318] dark:text-white">${r.reviewer_nama}</span>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold ${recClass}">${r.rekomendasi}</span>
                                    </div>
                                    <p class="text-gray-500 dark:text-gray-400 leading-relaxed">${r.catatan}</p>
                                    <div class="flex justify-between items-center text-[10px] text-gray-400 dark:text-gray-500 font-semibold mt-1">
                                        <span>Rating: ${'★'.repeat(r.rating)}${'☆'.repeat(5-r.rating)}</span>
                                        <span>${new Date(r.created_at).toLocaleDateString('id-ID')}</span>
                                    </div>
                                </div>
                            `;
                        });
                    }

                    document.getElementById('editor-decision-modal').classList.remove('hidden');
                }
            });
    }

    function closeEditorDecisionModal() {
        document.getElementById('editor-decision-modal').classList.add('hidden');
    }
</script>

<!-- Payment Simulation Modal -->
<div id="payment-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/55 backdrop-blur-sm px-4">
    <div class="bg-white dark:bg-[#1a2230] rounded-xl border border-gray-200 dark:border-gray-700 max-w-md w-full p-6 shadow-2xl flex flex-col gap-5">
        <div class="flex justify-between items-center pb-3 border-b border-gray-150 dark:border-gray-800">
            <h3 class="text-lg font-bold text-[#111318] dark:text-white">Simulasi Konfirmasi Pembayaran</h3>
            <button type="button" onclick="closePaymentModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-white flex items-center"><span class="material-symbols-outlined">close</span></button>
        </div>
        <div class="text-sm text-gray-650 dark:text-gray-300 flex flex-col gap-3">
            <div class="flex justify-between"><span class="font-medium text-gray-400">No. Invoice:</span><span id="modal-invoice" class="font-bold text-primary"></span></div>
            <div class="flex justify-between"><span class="font-medium text-gray-400">Total:</span><span id="modal-total" class="font-bold text-[#111318] dark:text-white"></span></div>
            
            <hr class="border-gray-150 dark:border-gray-800 my-2" />
            
            <div class="flex flex-col gap-1">
                <label class="text-xs font-bold text-[#111318] dark:text-gray-200">Unggah Bukti Transfer</label>
                <input required type="file" name="payment_proof" accept="image/jpeg, image/png, image/jpg" class="form-input w-full border border-gray-300 dark:border-gray-600 rounded-lg p-2 text-sm bg-slate-50 dark:bg-gray-800 text-[#111318] dark:text-white" />
                <p class="text-[10px] text-gray-500 mt-1">Format: JPG, PNG. Maks: 2MB.</p>
            </div>
        </div>
        <form id="payment-form" action="<?= BASEURL ?>/user/upload_bukti" method="POST" enctype="multipart/form-data" class="flex gap-3">
                        <?= Csrf::getInputField() ?>
            <input type="hidden" name="order_id" id="modal-order-id" value="">
            <button type="button" onclick="closePaymentModal()" class="flex-1 border border-gray-300 dark:border-gray-600 text-[#111318] dark:text-white font-bold py-2.5 rounded-lg text-sm hover:bg-slate-50 dark:hover:bg-gray-850 transition-colors">Batal</button>
            <button type="submit" class="flex-1 bg-primary hover:bg-primary-dark text-white font-bold py-2.5 rounded-lg text-sm transition-colors shadow-md">Kirim Bukti Pembayaran</button>
        </form>
    </div>
</div>

<!-- Manuscript Editorial Dashboard Modal -->
<div id="manuscript-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4 overflow-y-auto">
    <div class="bg-white dark:bg-[#1e2533] rounded-2xl border border-gray-200 dark:border-gray-700 max-w-4xl w-full p-6 md:p-8 shadow-2xl flex flex-col gap-6 my-8">
        <!-- Header -->
        <div class="flex justify-between items-start pb-4 border-b border-gray-200 dark:border-gray-700">
            <div>
                <span class="text-[10px] font-bold text-primary uppercase tracking-widest">Dasbor Editorial & Peninjauan Mitra Bestari</span>
                <h3 id="m-modal-title" class="text-xl font-extrabold text-[#111318] dark:text-white mt-1 leading-tight"></h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Oleh <span id="m-modal-author" class="font-bold"></span> (<span id="m-modal-email"></span>) • Kategori: <span id="m-modal-category" class="font-bold"></span></p>
            </div>
            <button type="button" onclick="closeManuscriptModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-white flex items-center p-1 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800"><span class="material-symbols-outlined">close</span></button>
        </div>

        <!-- Grid Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- LEFT PANEL: Timeline & Actions (Author Perspective) -->
            <div class="lg:col-span-7 flex flex-col gap-6">
                <!-- Status Header -->
                <div class="flex justify-between items-center bg-slate-50 dark:bg-gray-800/40 p-4 rounded-xl border border-gray-100 dark:border-gray-800">
                    <span class="text-xs font-semibold text-gray-500 dark:text-gray-400">Status Pengajuan</span>
                    <span id="m-modal-status"></span>
                </div>

                <!-- Progres Timeline -->
                <div class="flex flex-col gap-4">
                    <h4 class="font-bold text-xs text-[#111318] dark:text-white uppercase tracking-wider">Log Progres Naskah</h4>
                    
                    <div class="relative flex flex-col gap-6 pl-2">
                        <!-- Timeline line -->
                        <div class="absolute left-6 top-3 bottom-3 w-0.5 bg-gray-200 dark:bg-gray-800"></div>

                        <!-- Step 1: Submit -->
                        <div id="step-submit" class="flex gap-4 items-start relative z-10">
                            <span id="step-submit-icon" class="size-8 rounded-full bg-green-500 text-white flex items-center justify-center shrink-0 shadow-sm"><span class="material-symbols-outlined text-sm">check</span></span>
                            <div class="flex flex-col">
                                <span class="font-bold text-sm text-[#111318] dark:text-white">Pengajuan Naskah Berhasil</span>
                                <span class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Draf naskah telah diterima oleh sistem dan sedang dievaluasi oleh editor.</span>
                            </div>
                        </div>

                        <!-- Step 2: Peer Review -->
                        <div id="step-review" class="flex gap-4 items-start relative z-10">
                            <span id="step-review-icon" class="size-8 rounded-full bg-slate-200 dark:bg-gray-800 text-gray-500 dark:text-gray-400 flex items-center justify-center shrink-0 shadow-sm"><span class="material-symbols-outlined text-sm">rate_review</span></span>
                            <div class="flex flex-col">
                                <span class="font-bold text-sm text-[#111318] dark:text-white">Proses Penelaahan Sejawat (Peer Review)</span>
                                <span class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Evaluasi masukan dan koreksi ilmiah dari 2 reviewer eksternal Universitas Ma Chung.</span>
                                <!-- Editor notes display -->
                                <div class="bg-gray-50 dark:bg-gray-800/40 border border-gray-150 dark:border-gray-800 p-3 rounded-lg mt-2.5">
                                    <span class="font-bold text-[10px] text-primary uppercase">Catatan Evaluasi Editor:</span>
                                    <p id="editor-notes-display" class="text-xs text-gray-600 dark:text-gray-300 mt-1 italic"></p>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Decision -->
                        <div id="step-decision" class="flex gap-4 items-start relative z-10">
                            <span id="step-decision-icon" class="size-8 rounded-full bg-slate-200 dark:bg-gray-800 text-gray-500 dark:text-gray-400 flex items-center justify-center shrink-0 shadow-sm"><span class="material-symbols-outlined text-sm">gavel</span></span>
                            <div class="flex flex-col">
                                <span class="font-bold text-sm text-[#111318] dark:text-white">Keputusan Akhir Sidang Editorial</span>
                                <span class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Status penolakan atau persetujuan penerbitan resmi dengan ISBN oleh Dewan Editorial.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Upload Revision (Visible if status is 'Perlu Revisi') -->
                <div id="revision-upload-section" class="hidden bg-orange-50/50 dark:bg-orange-950/10 border border-orange-200 dark:border-orange-900/50 rounded-xl p-5 mt-2 flex flex-col gap-4">
                    <div>
                        <h4 class="font-bold text-sm text-orange-900 dark:text-orange-300 flex items-center gap-1.5"><span class="material-symbols-outlined">feedback</span> Upload File Revisi Naskah</h4>
                        <p class="text-xs text-orange-700 dark:text-orange-400 mt-1">Reviewer meminta perubahan pada naskah Anda. Harap perbaiki naskah sesuai masukan dan unggah di bawah ini.</p>
                    </div>
                    <form action="<?= BASEURL ?>/manuskrip/unggah_revisi" method="POST" enctype="multipart/form-data" class="flex flex-col gap-3">
                        <?= Csrf::getInputField() ?>
                        <input type="hidden" id="m-modal-id-rev" name="manuscript_id" value=""/>
                        <div class="flex items-center gap-3">
                            <input required name="file_revisi" type="file" accept=".doc,.docx,.pdf" class="form-input text-xs w-full border border-orange-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-[#111318] dark:text-white rounded-lg p-2"/>
                            <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white font-bold text-xs h-10 px-4 rounded-lg shrink-0 transition-colors shadow-md">Kirim Revisi</button>
                        </div>
                    </form>
                </div>
                
                <!-- Display Revision File If Any -->
                <div id="revision-file-info"></div>
            </div>

            <!-- RIGHT PANEL: Reviews Feed & Simulation Panel -->
            <div class="lg:col-span-5 flex flex-col gap-6">
                <!-- Peer Reviews Feed -->
                <div class="bg-slate-50 dark:bg-gray-800/40 p-5 rounded-xl border border-gray-150 dark:border-gray-800 flex flex-col gap-4">
                    <h4 class="font-bold text-xs text-[#111318] dark:text-white uppercase tracking-wider flex items-center gap-1.5"><span class="material-symbols-outlined text-sm">rate_review</span> Feed Penilaian Mitra Bestari</h4>
                    <div id="reviews-list-container" class="flex flex-col gap-3 max-h-[220px] overflow-y-auto pr-1"></div>
                </div>

                <!-- Informasi Alur Kerja Editorial -->
                <div class="bg-emerald-50/50 dark:bg-emerald-950/10 p-5 rounded-xl border border-emerald-200 dark:border-emerald-900/50 flex flex-col gap-3">
                    <h4 class="font-bold text-xs text-emerald-800 dark:text-emerald-300 uppercase tracking-wider flex items-center gap-1.5"><span class="material-symbols-outlined text-sm">info</span> Alur Kerja Penerbitan</h4>
                    <ul class="list-none space-y-2 text-xs text-emerald-700 dark:text-emerald-400">
                        <li class="flex items-start gap-2"><span class="material-symbols-outlined !text-sm shrink-0 mt-0.5">upload_file</span><span><strong>Pengajuan</strong> — Penulis mengirimkan draf naskah lengkap melalui sistem.</span></li>
                        <li class="flex items-start gap-2"><span class="material-symbols-outlined !text-sm shrink-0 mt-0.5">rate_review</span><span><strong>Peer Review</strong> — 2 reviewer eksternal menelaah dan memberikan masukan.</span></li>
                        <li class="flex items-start gap-2"><span class="material-symbols-outlined !text-sm shrink-0 mt-0.5">gavel</span><span><strong>Keputusan Editor</strong> — Editor-in-Chief mengevaluasi dan mengambil keputusan akhir.</span></li>
                        <li class="flex items-start gap-2"><span class="material-symbols-outlined !text-sm shrink-0 mt-0.5">menu_book</span><span><strong>Terbit</strong> — Naskah diterbitkan dengan ISBN resmi dari Ma Chung Press.</span></li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Reviewer Submit Modal -->
<div id="reviewer-submit-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="bg-white dark:bg-[#1e2533] rounded-2xl border border-gray-200 dark:border-gray-700 max-w-lg w-full p-6 shadow-2xl flex flex-col gap-5">
        <div class="flex justify-between items-center pb-3 border-b border-gray-150 dark:border-gray-800">
            <h3 class="text-lg font-bold text-[#111318] dark:text-white">Form Penilaian Mitra Bestari</h3>
            <button type="button" onclick="closeReviewSubmitModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-white flex items-center"><span class="material-symbols-outlined">close</span></button>
        </div>
        <div class="text-sm text-gray-655 dark:text-gray-300 flex flex-col gap-3">
            <div class="flex flex-col"><span class="font-medium text-xs text-gray-400">Judul Naskah</span><span id="rev-modal-title" class="font-bold text-[#111318] dark:text-white text-base mt-0.5"></span></div>
            <div class="flex justify-between"><span class="font-medium text-xs text-gray-400">Penulis</span><span id="rev-modal-author" class="font-bold text-[#111318] dark:text-white"></span></div>
            <div class="flex justify-between"><span class="font-medium text-xs text-gray-400">Kategori</span><span id="rev-modal-category" class="font-bold text-[#111318] dark:text-white"></span></div>
            
            <div class="flex items-center gap-2 p-2.5 bg-blue-50/50 dark:bg-blue-950/10 border border-blue-100 dark:border-blue-900/50 rounded-lg text-xs mt-1">
                <span class="material-symbols-outlined text-blue-500">download</span>
                <a id="rev-modal-download" href="" target="_blank" class="text-primary hover:underline font-bold">Unduh Berkas Naskah Utama</a>
            </div>

            <hr class="border-gray-150 dark:border-gray-800 my-2" />
            
            <form action="<?= BASEURL ?>/manuskrip/tambah_review" method="POST" class="flex flex-col gap-3">
                        <?= Csrf::getInputField() ?>
                <input type="hidden" id="rev-modal-id" name="manuscript_id" value=""/>
                <!-- Reviewer name is set to active user name -->
                <input type="hidden" name="reviewer_nama" value="<?= htmlspecialchars($data['user']['nama']) ?> (Mitra Bestari)"/>
                
                <div class="grid grid-cols-2 gap-3">
                    <div class="flex flex-col gap-1">
                        <label class="font-bold text-xs text-[#111318] dark:text-gray-200">Rekomendasi Ulasan</label>
                        <select name="rekomendasi" class="form-select text-xs p-2.5 bg-slate-50 dark:bg-gray-800 border-gray-205 dark:border-gray-700 text-[#111318] dark:text-white rounded-lg focus:ring-primary focus:border-primary">
                            <option value="Terima">Terima Tanpa Revisi</option>
                            <option value="Revisi">Perlu Revisi Naskah</option>
                            <option value="Tolak">Tolak Naskah</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="font-bold text-xs text-[#111318] dark:text-gray-200">Rating Kualitas (1-5)</label>
                        <input name="rating" type="number" min="1" max="5" value="4" class="form-input text-xs p-2.5 bg-slate-50 dark:bg-gray-800 border-gray-205 dark:border-gray-700 text-[#111318] dark:text-white rounded-lg focus:ring-primary focus:border-primary"/>
                    </div>
                </div>
                
                <div class="flex flex-col gap-1">
                    <label class="font-bold text-xs text-[#111318] dark:text-gray-200">Tinjauan Masukan & Catatan Kritis</label>
                    <textarea required name="catatan" placeholder="Tulis catatan masukan rinci untuk penulis..." rows="4" class="form-textarea text-xs p-2.5 bg-slate-50 dark:bg-gray-800 border-gray-205 dark:border-gray-700 text-[#111318] dark:text-white rounded-lg focus:ring-primary focus:border-primary"></textarea>
                </div>
                
                <div class="flex gap-3 mt-2">
                    <button type="button" onclick="closeReviewSubmitModal()" class="flex-1 border border-gray-300 dark:border-gray-600 text-[#111318] dark:text-white font-bold py-2.5 rounded-lg text-sm hover:bg-slate-50 dark:hover:bg-gray-800 transition-colors">Batal</button>
                    <button type="submit" class="flex-grow bg-primary hover:bg-primary-dark text-white font-bold py-2.5 rounded-lg text-sm transition-colors shadow-md">Kirim Penilaian Resmi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Editor Decision Modal -->
<div id="editor-decision-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4 overflow-y-auto">
    <div class="bg-white dark:bg-[#1e2533] rounded-2xl border border-gray-200 dark:border-gray-700 max-w-5xl w-full p-6 md:p-8 shadow-2xl flex flex-col gap-6 my-8">
        <!-- Header -->
        <div class="flex justify-between items-start pb-4 border-b border-gray-200 dark:border-gray-700">
            <div>
                <span class="text-[10px] font-bold text-primary uppercase tracking-widest flex items-center gap-1"><span class="material-symbols-outlined !text-xs">gavel</span> Keputusan Editorial Resmi</span>
                <h3 id="ed-modal-title" class="text-xl font-extrabold text-[#111318] dark:text-white mt-1 leading-tight"></h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Oleh <span id="ed-modal-author" class="font-bold"></span> (<span id="ed-modal-email"></span>) • Kategori: <span id="ed-modal-category" class="font-bold"></span></p>
            </div>
            <button type="button" onclick="closeEditorDecisionModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-white flex items-center p-1 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <!-- Grid Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- LEFT PANEL: Manuscript Info & Decision Form -->
            <div class="lg:col-span-7 flex flex-col gap-6">
                <!-- Status & Files -->
                <div class="flex flex-wrap items-center gap-3 bg-slate-50 dark:bg-gray-800/40 p-4 rounded-xl border border-gray-100 dark:border-gray-800">
                    <span class="text-xs font-semibold text-gray-500 dark:text-gray-400">Status Saat Ini:</span>
                    <span id="ed-modal-status"></span>
                    <div class="flex items-center gap-2 ml-auto">
                        <div class="flex items-center gap-1.5 text-xs">
                            <span class="material-symbols-outlined text-blue-500 !text-base">description</span>
                            <a id="ed-modal-download" href="" target="_blank" class="text-primary hover:underline font-bold"></a>
                        </div>
                        <div class="flex items-center gap-1.5 text-xs hidden">
                            <span class="material-symbols-outlined text-orange-500 !text-base">upload_file</span>
                            <a id="ed-modal-revision" href="" target="_blank" class="text-orange-600 hover:underline font-bold"></a>
                        </div>
                    </div>
                </div>

                <!-- Abstrak -->
                <div class="flex flex-col gap-2">
                    <h4 class="font-bold text-xs text-[#111318] dark:text-white uppercase tracking-wider flex items-center gap-1"><span class="material-symbols-outlined !text-sm">article</span> Abstrak Naskah</h4>
                    <p id="ed-modal-abstrak" class="text-xs text-gray-600 dark:text-gray-300 leading-relaxed bg-slate-50 dark:bg-gray-800/40 p-4 rounded-xl border border-gray-100 dark:border-gray-800 max-h-32 overflow-y-auto"></p>
                </div>

                <!-- Editor Decision Form -->
                <div class="bg-indigo-50/50 dark:bg-indigo-950/10 border border-indigo-200 dark:border-indigo-900/50 rounded-xl p-5 flex flex-col gap-4">
                    <h4 class="font-bold text-sm text-indigo-900 dark:text-indigo-300 flex items-center gap-1.5">
                        <span class="material-symbols-outlined">how_to_reg</span>
                        Formulir Keputusan Editor
                    </h4>
                    <form action="<?= BASEURL ?>/manuskrip/update_editor" method="POST" class="flex flex-col gap-4">
                        <?= Csrf::getInputField() ?>
                        <input type="hidden" id="ed-modal-id" name="manuscript_id" value=""/>
                        <div class="flex flex-col gap-1.5">
                            <label class="font-bold text-xs text-indigo-800 dark:text-indigo-300">Keputusan Status Naskah</label>
                            <select id="ed-status-select" name="status" class="form-select text-sm p-2.5 bg-white dark:bg-gray-800 border-indigo-200 dark:border-gray-700 text-[#111318] dark:text-white rounded-lg focus:ring-primary focus:border-primary">
                                <option value="Dalam Review">📋 Kirim ke Peer Review (Dalam Review)</option>
                                <option value="Perlu Revisi">🔄 Minta Revisi Naskah (Perlu Revisi)</option>
                                <option value="Diterima">✅ Setujui untuk Terbit (Diterima)</option>
                                <option value="Ditolak">❌ Tolak Naskah (Ditolak)</option>
                            </select>
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label class="font-bold text-xs text-indigo-800 dark:text-indigo-300">Catatan Editorial untuk Penulis</label>
                            <textarea id="ed-notes-textarea" required name="editor_notes" placeholder="Tulis instruksi, umpan balik, atau alasan keputusan editorial Anda..." rows="4" class="form-textarea text-sm p-3 bg-white dark:bg-gray-800 border-indigo-200 dark:border-gray-700 text-[#111318] dark:text-white rounded-lg focus:ring-primary focus:border-primary"></textarea>
                        </div>
                        <div class="flex gap-3 mt-1">
                            <button type="button" onclick="closeEditorDecisionModal()" class="flex-1 border border-gray-300 dark:border-gray-600 text-[#111318] dark:text-white font-bold py-2.5 rounded-lg text-sm hover:bg-slate-50 dark:hover:bg-gray-800 transition-colors">Batal</button>
                            <button type="submit" class="flex-grow bg-primary hover:bg-primary-dark text-white font-bold py-2.5 rounded-lg text-sm transition-colors shadow-md flex items-center justify-center gap-1.5">
                                <span class="material-symbols-outlined !text-base">send</span>
                                Kirim Keputusan Resmi
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- RIGHT PANEL: Reviews Feed -->
            <div class="lg:col-span-5 flex flex-col gap-6">
                <div class="bg-slate-50 dark:bg-gray-800/40 p-5 rounded-xl border border-gray-150 dark:border-gray-800 flex flex-col gap-4">
                    <h4 class="font-bold text-xs text-[#111318] dark:text-white uppercase tracking-wider flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-sm">rate_review</span>
                        Feed Penilaian Mitra Bestari
                    </h4>
                    <div id="ed-reviews-list" class="flex flex-col gap-3 max-h-[400px] overflow-y-auto pr-1"></div>
                </div>

                <!-- Info Box -->
                <div class="bg-amber-50/50 dark:bg-amber-950/10 border border-amber-200 dark:border-amber-900/50 p-4 rounded-xl text-xs text-amber-800 dark:text-amber-300">
                    <p class="font-bold flex items-center gap-1 mb-1"><span class="material-symbols-outlined !text-sm">info</span> Panduan Keputusan Editor</p>
                    <ul class="list-disc list-inside space-y-1 text-[11px] text-amber-700 dark:text-amber-400">
                        <li><strong>Dalam Review</strong>: Kirim naskah untuk ditinjau oleh reviewer sejawat.</li>
                        <li><strong>Perlu Revisi</strong>: Penulis wajib memperbaiki naskah sesuai masukan.</li>
                        <li><strong>Diterima</strong>: Naskah disetujui penerbitan resmi dengan ISBN.</li>
                        <li><strong>Ditolak</strong>: Naskah tidak memenuhi kriteria ilmiah.</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>
