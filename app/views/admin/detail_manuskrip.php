<?php $m = $data['manuskrip']; ?>
<div class="mb-6">
    <a href="<?= BASEURL ?>/admin/editorial" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 transition-colors mb-4">
        <span class="material-symbols-outlined !text-[18px] mr-1">arrow_back</span> Kembali ke Meja Redaksi
    </a>
    <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
        <div>
            <h3 class="font-bold text-2xl text-gray-900 leading-tight"><?= htmlspecialchars($m['judul']) ?></h3>
            <p class="text-gray-500 text-sm mt-1 flex items-center gap-2">
                <span class="material-symbols-outlined !text-[16px]">person</span> <?= htmlspecialchars($m['nama_penulis']) ?> &nbsp;|&nbsp; 
                <span class="material-symbols-outlined !text-[16px]">category</span> <?= htmlspecialchars($m['kategori']) ?>
            </p>
        </div>
        <div class="shrink-0">
            <?php if ($m['status'] == 'Pending'): ?>
                <span class="bg-yellow-100 text-yellow-800 px-4 py-2 rounded-lg text-sm font-bold flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-yellow-500 animate-pulse"></span> Menunggu Assign
                </span>
            <?php elseif ($m['status'] == 'Dalam Review'): ?>
                <span class="bg-blue-100 text-blue-800 px-4 py-2 rounded-lg text-sm font-bold flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span> Sedang Direview
                </span>
            <?php elseif ($m['status'] == 'Perlu Revisi'): ?>
                <span class="bg-orange-100 text-orange-800 px-4 py-2 rounded-lg text-sm font-bold flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-orange-500"></span> Revisi Penulis
                </span>
            <?php elseif ($m['status'] == 'Diterima'): ?>
                <span class="bg-green-100 text-green-800 px-4 py-2 rounded-lg text-sm font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined !text-[18px]">check_circle</span> Diterima
                </span>
            <?php elseif ($m['status'] == 'Ditolak'): ?>
                <span class="bg-red-100 text-red-800 px-4 py-2 rounded-lg text-sm font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined !text-[18px]">cancel</span> Ditolak
                </span>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Kolom Utama (Kiri) -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Abstrak -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h4 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                <span class="material-symbols-outlined text-gray-400">subject</span> Abstrak
            </h4>
            <div class="text-gray-600 text-sm leading-relaxed whitespace-pre-wrap bg-gray-50 p-4 rounded-xl border border-gray-100"><?= htmlspecialchars($m['abstrak']) ?></div>
        </div>

        <!-- Dokumen Naskah -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-blue-500">folder_open</span> Berkas Manuskrip
            </h4>
            <div class="flex flex-col sm:flex-row gap-4">
                <!-- Naskah Asli -->
                <div class="flex-1 border border-gray-200 rounded-xl p-4 hover:border-blue-300 transition-colors bg-gray-50">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="size-10 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined">description</span>
                        </div>
                        <div>
                            <h5 class="font-bold text-sm text-gray-800">Naskah Asli</h5>
                            <p class="text-xs text-gray-500">Dikirim: <?= date('d M Y', strtotime($m['created_at'])) ?></p>
                        </div>
                    </div>
                    <?php if ($m['file_naskah']): ?>
                        <a href="<?= BASEURL ?>/<?= htmlspecialchars($m['file_naskah']) ?>" target="_blank" class="mt-3 w-full bg-white border border-gray-200 text-gray-700 hover:text-blue-600 hover:border-blue-300 px-3 py-2 rounded-lg text-sm font-medium flex items-center justify-center gap-2 transition-colors shadow-sm">
                            <span class="material-symbols-outlined !text-[18px]">download</span> Unduh Naskah Asli
                        </a>
                    <?php else: ?>
                        <div class="mt-3 w-full bg-gray-100 text-gray-400 px-3 py-2 rounded-lg text-sm font-medium flex items-center justify-center gap-2">
                            Tidak ada berkas
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Naskah Revisi -->
                <div class="flex-1 border border-gray-200 rounded-xl p-4 hover:border-orange-300 transition-colors <?= $m['file_revisi'] ? 'bg-orange-50/50' : 'bg-gray-50' ?>">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="size-10 <?= $m['file_revisi'] ? 'bg-orange-100 text-orange-600' : 'bg-gray-200 text-gray-400' ?> rounded-lg flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined">edit_document</span>
                        </div>
                        <div>
                            <h5 class="font-bold text-sm <?= $m['file_revisi'] ? 'text-gray-800' : 'text-gray-400' ?>">Naskah Revisi</h5>
                            <p class="text-xs text-gray-500"><?= $m['file_revisi'] ? 'Telah diunggah penulis' : 'Belum ada revisi' ?></p>
                        </div>
                    </div>
                    <?php if ($m['file_revisi']): ?>
                        <a href="<?= BASEURL ?>/<?= htmlspecialchars($m['file_revisi']) ?>" target="_blank" class="mt-3 w-full bg-white border border-gray-200 text-gray-700 hover:text-orange-600 hover:border-orange-300 px-3 py-2 rounded-lg text-sm font-medium flex items-center justify-center gap-2 transition-colors shadow-sm">
                            <span class="material-symbols-outlined !text-[18px]">download</span> Unduh Revisi
                        </a>
                    <?php else: ?>
                        <div class="mt-3 w-full bg-gray-100 text-gray-400 px-3 py-2 rounded-lg text-sm font-medium flex items-center justify-center gap-2">
                            Belum tersedia
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Ulasan Reviewer -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-purple-500">rate_review</span> Hasil Ulasan (Reviewer)
            </h4>
            
            <?php if (empty($m['reviewer_id'])): ?>
                <div class="text-center p-6 bg-gray-50 border border-dashed border-gray-300 rounded-xl">
                    <span class="material-symbols-outlined text-gray-400 !text-4xl mb-2">assignment_late</span>
                    <p class="text-gray-500 text-sm">Naskah ini belum ditugaskan kepada siapapun.</p>
                </div>
            <?php else: ?>
                <div class="bg-purple-50/50 rounded-xl p-4 border border-purple-100 mb-4">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-2">
                            <div class="size-8 bg-purple-200 text-purple-700 rounded-full flex items-center justify-center font-bold text-sm">
                                <?= strtoupper(substr($m['reviewer_nama'], 0, 1)) ?>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-800"><?= htmlspecialchars($m['reviewer_nama']) ?></p>
                                <p class="text-xs text-gray-500"><?= htmlspecialchars($m['reviewer_email']) ?></p>
                            </div>
                        </div>
                        <span class="px-2 py-1 bg-purple-100 text-purple-700 rounded text-[10px] font-bold uppercase tracking-wider">Reviewer</span>
                    </div>
                </div>
                
                <div>
                    <h5 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Catatan Reviewer untuk Penulis:</h5>
                    <?php if (empty($m['editor_notes'])): ?>
                        <p class="text-gray-400 text-sm italic bg-gray-50 p-3 rounded-lg border border-gray-100">Reviewer belum memberikan catatan/keputusan.</p>
                    <?php else: ?>
                        <div class="text-gray-700 text-sm leading-relaxed whitespace-pre-wrap bg-yellow-50/50 p-4 rounded-xl border border-yellow-200 shadow-inner"><?= htmlspecialchars($m['editor_notes']) ?></div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Kolom Sidebar (Kanan) -->
    <div class="space-y-6">
        <!-- Informasi Penulis -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h4 class="font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">Kontak Penulis</h4>
            <div class="space-y-3">
                <div>
                    <p class="text-xs text-gray-500 font-medium">Nama Lengkap</p>
                    <p class="text-sm font-bold text-gray-800"><?= htmlspecialchars($m['nama_penulis']) ?></p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 font-medium">Email</p>
                    <a href="mailto:<?= htmlspecialchars($m['email']) ?>" class="text-sm font-medium text-blue-600 hover:underline"><?= htmlspecialchars($m['email']) ?></a>
                </div>
                <div>
                    <p class="text-xs text-gray-500 font-medium">Telepon/WhatsApp</p>
                    <p class="text-sm font-medium text-gray-800"><?= htmlspecialchars($m['telepon']) ?></p>
                </div>
            </div>
        </div>

        <!-- Catatan Internal Admin -->
        <div class="bg-slate-900 p-6 rounded-2xl shadow-md border border-slate-800 text-white relative overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-white opacity-5 rounded-full blur-2xl transform translate-x-1/2 -translate-y-1/2"></div>
            
            <h4 class="font-bold text-white mb-2 flex items-center gap-2 relative z-10">
                <span class="material-symbols-outlined text-slate-400">admin_panel_settings</span> Catatan Internal Admin
            </h4>
            <p class="text-xs text-slate-400 mb-4 relative z-10">Catatan ini HANYA terlihat oleh sesama Admin, tidak terlihat oleh Penulis atau Reviewer.</p>
            
            <form action="<?= BASEURL ?>/admin/simpan_catatan_admin" method="POST" class="relative z-10">
                <input type="hidden" name="manuskrip_id" value="<?= $m['id'] ?>">
                <textarea name="catatan_admin" rows="4" class="w-full rounded-xl bg-slate-800 border-slate-700 text-sm text-slate-200 placeholder-slate-500 focus:border-indigo-500 focus:ring-indigo-500 mb-3" placeholder="Tulis catatan internal di sini..."><?= htmlspecialchars($m['catatan_admin'] ?? '') ?></textarea>
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-xl text-sm font-bold transition-colors">Simpan Catatan Internal</button>
            </form>
        </div>
    </div>
</div>
