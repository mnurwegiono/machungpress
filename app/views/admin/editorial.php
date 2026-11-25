<div class="flex justify-between items-center mb-6">
    <h3 class="font-bold text-2xl text-gray-800">Meja Redaksi</h3>
    <a href="<?= BASEURL ?>/admin/laporan_manuskrip" class="bg-indigo-50 text-indigo-700 hover:bg-indigo-100 px-4 py-2 rounded-lg font-medium text-sm flex items-center gap-2 transition-colors">
        <span class="material-symbols-outlined !text-[20px]">analytics</span> Lihat Laporan
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200 text-gray-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-semibold">Naskah & Penulis</th>
                    <th class="px-6 py-4 font-semibold">Kategori</th>
                    <th class="px-6 py-4 font-semibold">Status & Reviewer</th>
                    <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($data['manuskrip'] as $m): ?>
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-800 text-sm mb-1"><?= htmlspecialchars($m['judul']) ?></div>
                        <div class="text-xs text-gray-500 flex items-center gap-1">
                            <span class="material-symbols-outlined !text-[14px]">person</span> <?= htmlspecialchars($m['nama_penulis']) ?>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        <span class="bg-gray-100 px-2 py-1 rounded-md text-xs font-medium"><?= htmlspecialchars($m['kategori']) ?></span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-col gap-2 items-start">
                            <?php if ($m['status'] == 'Pending'): ?>
                                <span class="bg-yellow-100 text-yellow-800 px-2.5 py-1 rounded-full text-xs font-medium">Menunggu Assign</span>
                            <?php elseif ($m['status'] == 'Dalam Review'): ?>
                                <span class="bg-blue-100 text-blue-800 px-2.5 py-1 rounded-full text-xs font-medium">Sedang Direview</span>
                            <?php elseif ($m['status'] == 'Perlu Revisi'): ?>
                                <span class="bg-orange-100 text-orange-800 px-2.5 py-1 rounded-full text-xs font-medium">Revisi Penulis</span>
                            <?php elseif ($m['status'] == 'Diterima'): ?>
                                <span class="bg-green-100 text-green-800 px-2.5 py-1 rounded-full text-xs font-medium">Diterima</span>
                            <?php elseif ($m['status'] == 'Ditolak'): ?>
                                <span class="bg-red-100 text-red-800 px-2.5 py-1 rounded-full text-xs font-medium">Ditolak</span>
                            <?php endif; ?>
                            
                            <?php if ($m['reviewer_nama']): ?>
                                <div class="text-[11px] text-gray-500 flex items-center gap-1 bg-gray-50 px-2 py-0.5 rounded border border-gray-200">
                                    <span class="material-symbols-outlined !text-[12px]">rate_review</span> <?= htmlspecialchars($m['reviewer_nama']) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <?php if (empty($m['reviewer_id'])): ?>
                                <button onclick="assignReviewer(<?= $m['id'] ?>, '<?= htmlspecialchars(addslashes($m['judul'])) ?>')" class="text-indigo-600 hover:bg-indigo-50 p-2 rounded transition-colors text-sm font-medium flex items-center gap-1" title="Tugaskan Reviewer">
                                    <span class="material-symbols-outlined !text-[18px]">person_add</span> Assign
                                </button>
                            <?php endif; ?>
                            
                            <a href="<?= BASEURL ?>/admin/detail_manuskrip/<?= $m['id'] ?>" class="text-blue-600 hover:bg-blue-50 p-2 rounded transition-colors" title="Lihat Detail">
                                <span class="material-symbols-outlined !text-[20px]">visibility</span>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                
                <?php if (empty($data['manuskrip'])): ?>
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                        Belum ada naskah yang masuk.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Assign Reviewer -->
<div id="modalAssign" class="fixed inset-0 z-50 hidden bg-gray-900/50 flex items-center justify-center p-4 backdrop-blur-sm transition-opacity">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden flex flex-col transform scale-100 transition-transform">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-gray-50/50">
            <h3 class="font-bold text-lg text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-indigo-600">assignment_ind</span> Tugaskan Reviewer
            </h3>
            <button onclick="document.getElementById('modalAssign').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 bg-white rounded-full p-1 shadow-sm">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="p-6">
            <p class="text-sm text-gray-600 mb-4">Pilih peninjau akademis untuk naskah: <br/><strong id="assignTitle" class="text-gray-900 mt-1 block"></strong></p>
            
            <form action="<?= BASEURL ?>/admin/assign_reviewer" method="POST" class="space-y-4">
                <input type="hidden" name="manuscript_id" id="assignId">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Reviewer</label>
                    <select name="reviewer_id" required class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <option value="">-- Pilih Reviewer --</option>
                        <?php foreach($data['reviewers'] as $rev): ?>
                            <option value="<?= $rev['id'] ?>"><?= htmlspecialchars($rev['nama']) ?> (<?= htmlspecialchars($rev['email']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('modalAssign').classList.add('hidden')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Batal</button>
                    <button type="submit" class="px-5 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-xl hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 shadow-md">Tugaskan Naskah</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function assignReviewer(id, title) {
    document.getElementById('assignId').value = id;
    document.getElementById('assignTitle').textContent = title;
    document.getElementById('modalAssign').classList.remove('hidden');
}
</script>
