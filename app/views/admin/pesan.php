<div class="mb-6">
    <h3 class="font-bold text-xl text-gray-800">Kotak Masuk (Pesan Kontak)</h3>
    <p class="text-sm text-gray-500">Baca pesan dan pertanyaan dari pengunjung situs (Hubungi Kami).</p>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
    <?php if (empty($data['messages'])): ?>
        <div class="p-12 text-center text-gray-500">
            <span class="material-symbols-outlined !text-6xl text-gray-300 mb-4">mail</span>
            <p>Belum ada pesan masuk dari pengunjung.</p>
        </div>
    <?php else: ?>
        <div class="divide-y divide-gray-100">
            <?php foreach ($data['messages'] as $msg): ?>
                <div class="p-6 transition-colors hover:bg-gray-50 <?= $msg['is_read'] == 0 ? 'bg-blue-50/30' : '' ?>">
                    <div class="flex justify-between items-start gap-4">
                        <div class="flex-grow min-w-0">
                            <div class="flex items-center gap-3 mb-1">
                                <h4 class="text-base <?= $msg['is_read'] == 0 ? 'font-bold text-blue-900' : 'font-semibold text-gray-800' ?>">
                                    <?= htmlspecialchars($msg['name']) ?> 
                                </h4>
                                <span class="text-sm text-gray-500">&lt;<?= htmlspecialchars($msg['email']) ?>&gt;</span>
                                <?php if ($msg['is_read'] == 0): ?>
                                    <span class="px-2 py-0.5 bg-blue-100 text-blue-700 text-[10px] font-bold rounded">Baru</span>
                                <?php endif; ?>
                            </div>
                            <div class="text-sm font-medium text-gray-700 mb-2">
                                Subjek: <?= htmlspecialchars(ucfirst($msg['subject'])) ?>
                            </div>
                            <div class="text-sm text-gray-600 bg-white border border-gray-200 p-4 rounded-lg mt-2 leading-relaxed">
                                <?= nl2br(htmlspecialchars($msg['message'])) ?>
                            </div>
                        </div>
                        <div class="flex flex-col items-end gap-3 shrink-0">
                            <span class="text-xs text-gray-400 font-medium whitespace-nowrap">
                                <?= date('d M Y, H:i', strtotime($msg['created_at'])) ?>
                            </span>
                            <div class="flex gap-2">
                                <?php if ($msg['is_read'] == 0): ?>
                                    <a href="<?= BASEURL ?>/admin/baca_pesan/<?= $msg['id'] ?>" class="flex items-center gap-1 text-xs font-medium text-blue-600 hover:bg-blue-50 px-2 py-1.5 rounded transition-colors" title="Tandai sudah dibaca">
                                        <span class="material-symbols-outlined !text-[16px]">mark_email_read</span> Baca
                                    </a>
                                <?php endif; ?>
                                <a href="<?= BASEURL ?>/admin/hapus_pesan/<?= $msg['id'] ?>" onclick="return confirm('Yakin ingin menghapus pesan ini permanen?');" class="flex items-center gap-1 text-xs font-medium text-red-600 hover:bg-red-50 px-2 py-1.5 rounded transition-colors" title="Hapus pesan">
                                    <span class="material-symbols-outlined !text-[16px]">delete</span> Hapus
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
