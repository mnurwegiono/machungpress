<div class="flex justify-between items-center mb-6">
    <h3 class="font-bold text-xl text-gray-800">Manajemen Banner / Slider</h3>
    <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium text-sm flex items-center gap-2 transition-colors">
        <span class="material-symbols-outlined !text-[20px]">add_photo_alternate</span> Tambah Banner
    </button>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 text-sm">
                    <th class="px-6 py-4 font-semibold w-16">No</th>
                    <th class="px-6 py-4 font-semibold">Preview Konten</th>
                    <th class="px-6 py-4 font-semibold">Tipe Visual</th>
                    <th class="px-6 py-4 font-semibold">Status</th>
                    <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (empty($data['banners'])): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            Belum ada banner yang ditambahkan.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($data['banners'] as $b): ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-sm text-gray-600"><?= $b['order_num'] ?></td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-800 text-sm"><?= htmlspecialchars($b['title_primary']) ?></div>
                                <div class="text-sm font-semibold" style="color: <?= htmlspecialchars($b['text_color']) ?>"><?= htmlspecialchars($b['title_secondary']) ?></div>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <?php if($b['image_type'] == 'image'): ?>
                                    <span class="px-2 py-1 bg-blue-50 text-blue-700 text-xs rounded border border-blue-100 font-medium flex inline-flex items-center gap-1 w-max">
                                        <span class="material-symbols-outlined !text-[14px]">image</span> Gambar
                                    </span>
                                <?php else: ?>
                                    <span class="px-2 py-1 bg-purple-50 text-purple-700 text-xs rounded border border-purple-100 font-medium flex inline-flex items-center gap-1 w-max">
                                        <span class="material-symbols-outlined !text-[14px]">category</span> Ikon
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4">
                                <?php if ($b['is_active']): ?>
                                    <span class="px-2.5 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">Aktif</span>
                                <?php else: ?>
                                    <span class="px-2.5 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-medium">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button" onclick="editBanner(<?= htmlspecialchars(json_encode($b)) ?>)" class="text-blue-600 hover:bg-blue-50 p-1.5 rounded transition-colors" title="Edit Banner">
                                        <span class="material-symbols-outlined !text-[20px]">edit</span>
                                    </button>
                                    <a href="<?= BASEURL ?>/admin/hapus_banner/<?= $b['id'] ?>" onclick="return confirm('Yakin ingin menghapus banner ini?');" class="text-red-600 hover:bg-red-50 p-1.5 rounded transition-colors" title="Hapus Banner">
                                        <span class="material-symbols-outlined !text-[20px]">delete</span>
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

<!-- Modal Tambah Banner -->
<div id="modalTambah" class="fixed inset-0 z-50 hidden bg-gray-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-hidden flex flex-col">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h3 class="font-bold text-lg text-gray-800">Tambah Banner Baru</h3>
            <button onclick="document.getElementById('modalTambah').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="p-6 overflow-y-auto">
            <form action="<?= BASEURL ?>/admin/tambah_banner" method="POST" enctype="multipart/form-data" class="space-y-4">
                        <?= Csrf::getInputField() ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul Utama</label>
                        <input type="text" name="title_primary" required placeholder="Misal: PROMO MERDEKA" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul Kedua</label>
                        <input type="text" name="title_secondary" required placeholder="Misal: DISKON 50%" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Warna Judul Kedua (HEX)</label>
                        <input type="text" name="text_color" value="#b30000" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil (Sort Order)</label>
                        <input type="number" name="order_num" value="0" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Tambahan</label>
                        <textarea name="description" rows="3" placeholder="Teks kecil di bawah judul (Bisa menerima HTML)" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm font-mono text-xs"></textarea>
                    </div>
                    
                    <div class="md:col-span-2 border-t pt-4 mt-2">
                        <h4 class="font-semibold text-sm mb-3">Pengaturan Tombol Aksi</h4>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Teks Tombol</label>
                        <input type="text" name="button_text" required placeholder="Misal: BELANJA SEKARANG" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tautan Tombol (URL)</label>
                        <input type="text" name="button_link" required placeholder="Misal: /buku" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ikon Tombol (Google Material)</label>
                        <input type="text" name="button_icon" value="chevron_right" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    
                    <div class="md:col-span-2 border-t pt-4 mt-2">
                        <h4 class="font-semibold text-sm mb-3">Pengaturan Latar Belakang (Kanan)</h4>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Visual Latar</label>
                        <select name="image_type" id="tambah_image_type" onchange="toggleImageType('tambah')" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            <option value="image">Gambar Upload (.png/.jpg)</option>
                            <option value="icon">Ikon Material Raksasa</option>
                        </select>
                    </div>
                    <div id="tambah_input_image">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Unggah Gambar</label>
                        <input type="file" name="image_content" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>
                    <div id="tambah_input_icon" class="hidden">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Ikon Material</label>
                        <input type="text" name="icon_content" placeholder="Misal: local_offer" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    
                    <div class="md:col-span-2 flex items-center gap-2 mt-2">
                        <input type="checkbox" name="is_active" id="tambah_is_active" value="1" checked class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <label for="tambah_is_active" class="text-sm font-medium text-gray-700">Tampilkan banner ini ke publik</label>
                    </div>
                </div>
                
                <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700">Simpan Banner</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Banner -->
<div id="modalEdit" class="fixed inset-0 z-50 hidden bg-gray-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-hidden flex flex-col">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h3 class="font-bold text-lg text-gray-800">Edit Banner</h3>
            <button onclick="document.getElementById('modalEdit').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="p-6 overflow-y-auto">
            <form action="<?= BASEURL ?>/admin/ubah_banner" method="POST" enctype="multipart/form-data" class="space-y-4">
                        <?= Csrf::getInputField() ?>
                <input type="hidden" name="id" id="edit_id">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul Utama</label>
                        <input type="text" name="title_primary" id="edit_title_primary" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul Kedua</label>
                        <input type="text" name="title_secondary" id="edit_title_secondary" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Warna Judul Kedua (HEX)</label>
                        <input type="text" name="text_color" id="edit_text_color" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil (Sort Order)</label>
                        <input type="number" name="order_num" id="edit_order_num" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Tambahan</label>
                        <textarea name="description" id="edit_description" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm font-mono text-xs"></textarea>
                    </div>
                    
                    <div class="md:col-span-2 border-t pt-4 mt-2">
                        <h4 class="font-semibold text-sm mb-3">Pengaturan Tombol Aksi</h4>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Teks Tombol</label>
                        <input type="text" name="button_text" id="edit_button_text" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tautan Tombol (URL)</label>
                        <input type="text" name="button_link" id="edit_button_link" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ikon Tombol (Google Material)</label>
                        <input type="text" name="button_icon" id="edit_button_icon" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    
                    <div class="md:col-span-2 border-t pt-4 mt-2">
                        <h4 class="font-semibold text-sm mb-3">Pengaturan Latar Belakang (Kanan)</h4>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Visual Latar</label>
                        <select name="image_type" id="edit_image_type" onchange="toggleImageType('edit')" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            <option value="image">Gambar Upload (.png/.jpg)</option>
                            <option value="icon">Ikon Material Raksasa</option>
                        </select>
                    </div>
                    <div id="edit_input_image">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ganti Gambar (Kosongi jika tidak diubah)</label>
                        <input type="file" name="image_content" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>
                    <div id="edit_input_icon" class="hidden">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Ikon Material</label>
                        <input type="text" name="icon_content" id="edit_icon_content" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    
                    <div class="md:col-span-2 flex items-center gap-2 mt-2">
                        <input type="checkbox" name="is_active" id="edit_is_active" value="1" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <label for="edit_is_active" class="text-sm font-medium text-gray-700">Tampilkan banner ini ke publik</label>
                    </div>
                </div>
                
                <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleImageType(mode) {
    const type = document.getElementById(mode + '_image_type').value;
    if (type === 'image') {
        document.getElementById(mode + '_input_image').classList.remove('hidden');
        document.getElementById(mode + '_input_icon').classList.add('hidden');
    } else {
        document.getElementById(mode + '_input_image').classList.add('hidden');
        document.getElementById(mode + '_input_icon').classList.remove('hidden');
    }
}

function editBanner(data) {
    document.getElementById('edit_id').value = data.id;
    document.getElementById('edit_title_primary').value = data.title_primary;
    document.getElementById('edit_title_secondary').value = data.title_secondary;
    document.getElementById('edit_text_color').value = data.text_color;
    document.getElementById('edit_order_num').value = data.order_num;
    document.getElementById('edit_description').value = data.description;
    document.getElementById('edit_button_text').value = data.button_text;
    document.getElementById('edit_button_link').value = data.button_link;
    document.getElementById('edit_button_icon').value = data.button_icon;
    
    document.getElementById('edit_image_type').value = data.image_type;
    toggleImageType('edit');
    if(data.image_type === 'icon') {
        document.getElementById('edit_icon_content').value = data.image_content;
    }
    
    document.getElementById('edit_is_active').checked = data.is_active == 1;
    
    document.getElementById('modalEdit').classList.remove('hidden');
}
</script>
