<?php $m = $data['manuskrip']; ?>
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-[1240px] mx-auto px-4">
        
        <div class="mb-6">
            <a href="<?= BASEURL ?>/reviewer" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-orange-600 transition-colors mb-4">
                <span class="material-symbols-outlined !text-[18px] mr-1">arrow_back</span> Kembali ke Dasbor
            </a>
            <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                <div>
                    <h1 class="font-black text-2xl md:text-3xl text-gray-900 leading-tight mb-2"><?= htmlspecialchars($m['judul']) ?></h1>
                    <p class="text-gray-500 text-sm flex items-center gap-2">
                        <span class="material-symbols-outlined !text-[16px]">person</span> <?= htmlspecialchars($m['nama_penulis']) ?>
                    </p>
                </div>
                <div class="shrink-0">
                    <span class="bg-white border border-gray-200 text-gray-600 px-4 py-2 rounded-xl text-sm font-bold flex items-center gap-2 shadow-sm">
                        Status Saat Ini: 
                        <?php if ($m['status'] == 'Dalam Review'): ?>
                            <span class="text-blue-600">Sedang Direview</span>
                        <?php elseif ($m['status'] == 'Perlu Revisi'): ?>
                            <span class="text-orange-600">Revisi Penulis</span>
                        <?php elseif ($m['status'] == 'Diterima'): ?>
                            <span class="text-green-600">Diterima</span>
                        <?php elseif ($m['status'] == 'Ditolak'): ?>
                            <span class="text-red-600">Ditolak</span>
                        <?php else: ?>
                            <span><?= htmlspecialchars($m['status']) ?></span>
                        <?php endif; ?>
                    </span>
                </div>
            </div>
        </div>

        <?php Flasher::flash(); ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Kolom Konten -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Abstrak -->
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <h3 class="font-bold text-lg text-gray-800 mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-orange-500">subject</span> Abstrak Naskah
                    </h3>
                    <div class="text-gray-600 leading-relaxed whitespace-pre-wrap font-serif text-lg bg-gray-50/50 p-6 rounded-2xl border border-gray-100"><?= htmlspecialchars($m['abstrak']) ?></div>
                </div>

                <!-- Formulir Penilaian -->
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-orange-50 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                    
                    <h3 class="font-bold text-lg text-gray-800 mb-2 relative z-10 flex items-center gap-2">
                        <span class="material-symbols-outlined text-blue-500">rate_review</span> Formulir Keputusan Editorial
                    </h3>
                    <p class="text-gray-500 text-sm mb-6 relative z-10">Berikan catatan revisi dan tentukan status kelayakan publikasi untuk naskah ini.</p>
                    
                    <form action="<?= BASEURL ?>/reviewer/update_status" method="POST" class="relative z-10">
                        <input type="hidden" name="manuskrip_id" value="<?= $m['id'] ?>">
                        
                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Catatan Review (Dapat dilihat oleh Penulis)</label>
                            <textarea name="editor_notes" rows="8" required class="w-full rounded-2xl border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 text-sm bg-gray-50" placeholder="Tuliskan saran, kritik, atau bagian yang perlu direvisi oleh penulis..."><?= htmlspecialchars($m['editor_notes'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="mb-8">
                            <label class="block text-sm font-bold text-gray-700 mb-3">Keputusan Kelayakan Publikasi</label>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <label class="relative flex items-center p-4 border rounded-2xl cursor-pointer hover:bg-blue-50 transition-colors <?= $m['status'] == 'Perlu Revisi' ? 'border-blue-500 bg-blue-50' : 'border-gray-200' ?>">
                                    <input type="radio" name="status" value="Perlu Revisi" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300" <?= $m['status'] == 'Perlu Revisi' ? 'checked' : '' ?> required>
                                    <span class="ml-3 font-bold text-sm text-gray-900 block">Perlu Revisi</span>
                                </label>
                                <label class="relative flex items-center p-4 border rounded-2xl cursor-pointer hover:bg-green-50 transition-colors <?= $m['status'] == 'Diterima' ? 'border-green-500 bg-green-50' : 'border-gray-200' ?>">
                                    <input type="radio" name="status" value="Diterima" class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300" <?= $m['status'] == 'Diterima' ? 'checked' : '' ?>>
                                    <span class="ml-3 font-bold text-sm text-gray-900 block">Diterima (Lolos)</span>
                                </label>
                                <label class="relative flex items-center p-4 border rounded-2xl cursor-pointer hover:bg-red-50 transition-colors <?= $m['status'] == 'Ditolak' ? 'border-red-500 bg-red-50' : 'border-gray-200' ?>">
                                    <input type="radio" name="status" value="Ditolak" class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300" <?= $m['status'] == 'Ditolak' ? 'checked' : '' ?>>
                                    <span class="ml-3 font-bold text-sm text-gray-900 block">Ditolak</span>
                                </label>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">
                                <span class="font-semibold">Catatan:</span> Memilih "Perlu Revisi" akan membuka kolom unggah naskah baru di dasbor penulis.
                            </p>
                        </div>
                        
                        <div class="flex justify-end">
                            <button type="submit" class="bg-orange-600 hover:bg-orange-500 text-white px-8 py-3 rounded-xl font-bold transition-colors shadow-md hover:shadow-lg flex items-center gap-2">
                                <span class="material-symbols-outlined !text-[20px]">save</span> Simpan Hasil Review
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Kolom Sidebar -->
            <div class="space-y-6">
                <!-- Unduh File -->
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">Berkas Manuskrip</h3>
                    
                    <div class="space-y-4">
                        <!-- Naskah Asli -->
                        <div class="bg-blue-50/50 rounded-2xl p-4 border border-blue-100">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="size-10 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined">description</span>
                                </div>
                                <div>
                                    <p class="font-bold text-sm text-gray-800">Naskah Utama (Asli)</p>
                                    <p class="text-xs text-gray-500">Submisi Awal</p>
                                </div>
                            </div>
                            <a href="<?= BASEURL ?>/<?= htmlspecialchars($m['file_naskah']) ?>" target="_blank" class="block w-full bg-white text-center text-blue-700 hover:bg-blue-600 hover:text-white border border-blue-200 px-4 py-2.5 rounded-xl text-sm font-bold transition-colors shadow-sm">
                                Unduh Naskah Asli
                            </a>
                        </div>
                        
                        <!-- Naskah Revisi -->
                        <div class="bg-orange-50/50 rounded-2xl p-4 border border-orange-100">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="size-10 <?= $m['file_revisi'] ? 'bg-orange-100 text-orange-600' : 'bg-gray-100 text-gray-400' ?> rounded-xl flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined">edit_document</span>
                                </div>
                                <div>
                                    <p class="font-bold text-sm <?= $m['file_revisi'] ? 'text-gray-800' : 'text-gray-500' ?>">Naskah Revisi</p>
                                    <p class="text-xs text-gray-500"><?= $m['file_revisi'] ? 'Baru diunggah' : 'Belum tersedia' ?></p>
                                </div>
                            </div>
                            
                            <?php if ($m['file_revisi']): ?>
                                <a href="<?= BASEURL ?>/<?= htmlspecialchars($m['file_revisi']) ?>" target="_blank" class="block w-full bg-white text-center text-orange-600 hover:bg-orange-600 hover:text-white border border-orange-200 px-4 py-2.5 rounded-xl text-sm font-bold transition-colors shadow-sm">
                                    Unduh Naskah Revisi
                                </a>
                            <?php else: ?>
                                <div class="block w-full bg-gray-100 text-center text-gray-400 px-4 py-2.5 rounded-xl text-sm font-bold">
                                    Belum ada revisi
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
