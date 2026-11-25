<div class="flex justify-between items-center mb-6">
    <h3 class="font-bold text-xl text-gray-800">Manajemen Buku</h3>
    <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium text-sm flex items-center gap-2 transition-colors">
        <span class="material-symbols-outlined !text-[20px]">add</span> Tambah Buku
    </button>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200 text-gray-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-semibold">Buku</th>
                    <th class="px-6 py-4 font-semibold">Kategori</th>
                    <th class="px-6 py-4 font-semibold">Harga</th>
                    <th class="px-6 py-4 font-semibold">Stok</th>
                    <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php foreach ($data['buku'] as $b): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-4">
                            <div class="h-16 w-12 bg-gray-200 rounded shrink-0 overflow-hidden">
                                <img src="<?= $b['gambar'] ?>" class="w-full h-full object-cover" alt="Cover">
                            </div>
                            <div>
                                <div class="font-bold text-gray-800 text-sm mb-1"><?= htmlspecialchars($b['judul']) ?></div>
                                <div class="text-xs text-gray-500"><?= htmlspecialchars($b['penulis']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600"><?= htmlspecialchars($b['kategori']) ?></td>
                    <td class="px-6 py-4 text-sm font-semibold text-gray-800">
                        <?= $b['harga'] > 0 ? 'Rp' . number_format($b['harga'], 0, ',', '.') : '<span class="text-green-600">Gratis (OA)</span>' ?>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        <?= $b['stok'] ?>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="#" class="text-blue-600 hover:bg-blue-50 p-2 rounded transition-colors" title="Edit">
                                <span class="material-symbols-outlined !text-[20px]">edit</span>
                            </a>
                            <a href="<?= BASEURL ?>/admin/hapus_buku/<?= $b['id'] ?>" onclick="return confirm('Yakin ingin menghapus buku ini?');" class="text-red-600 hover:bg-red-50 p-2 rounded transition-colors" title="Hapus">
                                <span class="material-symbols-outlined !text-[20px]">delete</span>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Buku -->
<div id="modalTambah" class="fixed inset-0 z-50 hidden bg-gray-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-hidden flex flex-col">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h3 class="font-bold text-lg text-gray-800">Tambah Buku Baru</h3>
            <button onclick="document.getElementById('modalTambah').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="p-6 overflow-y-auto">
            <form action="<?= BASEURL ?>/admin/tambah_buku" method="POST" enctype="multipart/form-data" class="space-y-4">
                        <?= Csrf::getInputField() ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul Buku</label>
                        <input type="text" name="judul" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Penulis</label>
                        <input type="text" name="penulis" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">ISBN</label>
                        <input type="text" name="isbn" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                        <select name="kategori" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            <?php if(!empty($data['kategori'])): ?>
                                <?php foreach($data['kategori'] as $k): ?>
                                    <option value="<?= htmlspecialchars($k['nama_kategori']) ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="Umum">Umum</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                        <input type="number" name="harga" value="0" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
                        <input type="number" name="stok" value="0" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Penerbit & Tahun</label>
                        <div class="flex gap-4">
                            <input type="text" name="penerbit" value="Ma Chung Press" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            <input type="number" name="tahun_terbit" value="<?= date('Y') ?>" class="w-32 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        </div>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi/Sinopsis</label>
                        <textarea name="deskripsi" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Cover Buku</label>
                        <input type="file" name="gambar" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>
                    <div class="flex flex-col gap-3 pt-6 md:col-span-2">
                        <div class="flex items-center">
                            <input id="is_open_access" name="is_open_access" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <label for="is_open_access" class="ml-2 block text-sm font-medium text-gray-900">Buku Open Access (Gratis dibaca)</label>
                        </div>
                        <div class="flex items-center">
                            <input id="is_bundle" name="is_bundle" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <label for="is_bundle" class="ml-2 block text-sm font-medium text-gray-900">Jadikan Paket Hemat (Bundle)</label>
                        </div>
                        <div class="flex items-center gap-4 bg-purple-50 p-3 rounded-lg border border-purple-100">
                            <div class="flex items-center">
                                <input id="is_preorder" name="is_preorder" type="checkbox" class="h-4 w-4 rounded border-purple-300 text-purple-600 focus:ring-purple-500">
                                <label for="is_preorder" class="ml-2 block text-sm font-bold text-purple-900">Aktifkan Mode Pre-Order (POD)</label>
                            </div>
                            <div class="flex items-center gap-2">
                                <label class="text-sm text-purple-800">Target PO:</label>
                                <input type="number" name="preorder_target" value="100" class="w-24 rounded-md border-purple-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 text-sm">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">Simpan Buku</button>
                </div>
            </form>
        </div>
    </div>
</div>
