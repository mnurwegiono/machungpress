<div class="flex justify-between items-center mb-6">
    <h3 class="font-bold text-xl text-gray-800">Manajemen Kategori</h3>
    <button onclick="document.getElementById('modalTambahKategori').classList.remove('hidden')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium text-sm flex items-center gap-2 transition-colors">
        <span class="material-symbols-outlined !text-[20px]">add</span> Tambah Kategori
    </button>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200 text-gray-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-semibold">Nama Kategori</th>
                    <th class="px-6 py-4 font-semibold">Peruntukan (Jenis)</th>
                    <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php if (empty($data['kategori'])): ?>
                <tr>
                    <td colspan="3" class="px-6 py-8 text-center text-gray-500">
                        Belum ada kategori yang ditambahkan.
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($data['kategori'] as $k): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-800 text-sm"><?= htmlspecialchars($k['nama_kategori']) ?></div>
                        </td>
                        <td class="px-6 py-4">
                            <?php 
                                $jenisColor = 'bg-gray-100 text-gray-700';
                                if ($k['jenis'] === 'Buku') $jenisColor = 'bg-blue-100 text-blue-700';
                                elseif ($k['jenis'] === 'Berita') $jenisColor = 'bg-orange-100 text-orange-700';
                                elseif ($k['jenis'] === 'Manuskrip') $jenisColor = 'bg-purple-100 text-purple-700';
                            ?>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold <?= $jenisColor ?>"><?= htmlspecialchars($k['jenis']) ?></span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <button type="button" onclick="editKategori(<?= htmlspecialchars(json_encode($k)) ?>)" class="text-blue-600 hover:bg-blue-50 p-1.5 rounded transition-colors" title="Edit Kategori">
                                    <span class="material-symbols-outlined !text-[18px]">edit</span>
                                </button>
                                <a href="<?= BASEURL ?>/admin/hapus_kategori/<?= $k['id'] ?>" onclick="return confirm('Yakin ingin menghapus kategori ini? Menghapus kategori dapat menyebabkan data yang terkait tidak memiliki kategori.');" class="text-red-600 hover:bg-red-50 p-1.5 rounded transition-colors" title="Hapus Kategori">
                                    <span class="material-symbols-outlined !text-[18px]">delete</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Kategori -->
<div id="modalTambahKategori" class="fixed inset-0 z-50 hidden bg-gray-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md overflow-hidden flex flex-col">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h3 class="font-bold text-lg text-gray-800">Tambah Kategori Baru</h3>
            <button onclick="document.getElementById('modalTambahKategori').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="p-6">
            <form action="<?= BASEURL ?>/admin/tambah_kategori" method="POST" class="space-y-4">
                        <?= Csrf::getInputField() ?>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
                    <input type="text" name="nama_kategori" required placeholder="Contoh: Psikologi, Sains, dll." class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Peruntukan (Jenis)</label>
                    <select name="jenis" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        <option value="Buku">Buku</option>
                        <option value="Berita">Berita & Artikel</option>
                        <option value="Manuskrip">Manuskrip (Editorial)</option>
                    </select>
                </div>
                
                <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('modalTambahKategori').classList.add('hidden')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Kategori -->
<div id="modalEditKategori" class="fixed inset-0 z-50 hidden bg-gray-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md overflow-hidden flex flex-col">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h3 class="font-bold text-lg text-gray-800">Edit Kategori</h3>
            <button onclick="document.getElementById('modalEditKategori').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="p-6">
            <form action="<?= BASEURL ?>/admin/ubah_kategori" method="POST" class="space-y-4">
                        <?= Csrf::getInputField() ?>
                <input type="hidden" name="id" id="edit_kategori_id">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
                    <input type="text" name="nama_kategori" id="edit_nama_kategori" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Peruntukan (Jenis)</label>
                    <select name="jenis" id="edit_jenis" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        <option value="Buku">Buku</option>
                        <option value="Berita">Berita & Artikel</option>
                        <option value="Manuskrip">Manuskrip (Editorial)</option>
                    </select>
                </div>
                
                <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('modalEditKategori').classList.add('hidden')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editKategori(data) {
    document.getElementById('edit_kategori_id').value = data.id;
    document.getElementById('edit_nama_kategori').value = data.nama_kategori;
    document.getElementById('edit_jenis').value = data.jenis;
    
    document.getElementById('modalEditKategori').classList.remove('hidden');
}
</script>
