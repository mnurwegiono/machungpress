<div class="flex justify-between items-center mb-6">
    <h3 class="font-bold text-xl text-gray-800">Manajemen Kupon Diskon (Voucher)</h3>
    <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium text-sm flex items-center gap-2 transition-colors">
        <span class="material-symbols-outlined !text-[20px]">add_circle</span> Tambah Voucher
    </button>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 text-sm">
                    <th class="px-6 py-4 font-semibold">Kode Voucher</th>
                    <th class="px-6 py-4 font-semibold">Nilai Diskon</th>
                    <th class="px-6 py-4 font-semibold">Min. Belanja</th>
                    <th class="px-6 py-4 font-semibold text-center">Kuota / Terpakai</th>
                    <th class="px-6 py-4 font-semibold text-center">Status</th>
                    <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (empty($data['vouchers'])): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            Belum ada voucher diskon.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($data['vouchers'] as $v): ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <span class="font-mono font-bold bg-gray-100 text-gray-800 px-2 py-1 rounded text-sm tracking-wider border border-gray-200">
                                    <?= htmlspecialchars($v['code']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <?php if ($v['discount_type'] == 'percent'): ?>
                                    <span class="font-bold text-green-600"><?= (int)$v['discount_value'] ?>%</span>
                                <?php else: ?>
                                    <span class="font-bold text-blue-600">Rp <?= number_format($v['discount_value'], 0, ',', '.') ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                Rp <?= number_format($v['min_purchase'], 0, ',', '.') ?>
                            </td>
                            <td class="px-6 py-4 text-center text-sm">
                                <span class="font-bold text-gray-800"><?= $v['used_count'] ?></span>
                                <span class="text-gray-400 mx-1">/</span>
                                <span class="text-gray-500"><?= $v['quota'] ? $v['quota'] : '∞' ?></span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <?php if ($v['is_active']): ?>
                                    <span class="px-2.5 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">Aktif</span>
                                <?php else: ?>
                                    <span class="px-2.5 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-medium">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button" onclick="editVoucher(<?= htmlspecialchars(json_encode($v)) ?>)" class="text-blue-600 hover:bg-blue-50 p-1.5 rounded transition-colors" title="Edit Voucher">
                                        <span class="material-symbols-outlined !text-[20px]">edit</span>
                                    </button>
                                    <a href="<?= BASEURL ?>/admin/hapus_voucher/<?= $v['id'] ?>" onclick="return confirm('Yakin ingin menghapus voucher ini?');" class="text-red-600 hover:bg-red-50 p-1.5 rounded transition-colors" title="Hapus Voucher">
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

<!-- Modal Tambah Voucher -->
<div id="modalTambah" class="fixed inset-0 z-50 hidden bg-gray-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-hidden flex flex-col">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h3 class="font-bold text-lg text-gray-800">Tambah Voucher Baru</h3>
            <button onclick="document.getElementById('modalTambah').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="p-6 overflow-y-auto">
            <form action="<?= BASEURL ?>/admin/tambah_voucher" method="POST" class="space-y-4">
                        <?= Csrf::getInputField() ?>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kode Voucher</label>
                    <input type="text" name="code" required placeholder="Misal: MERDEKA50" class="uppercase font-mono w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Diskon</label>
                        <select name="discount_type" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            <option value="fixed">Nominal Rp (Fixed)</option>
                            <option value="percent">Persentase (%)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Diskon</label>
                        <input type="number" name="discount_value" required placeholder="Misal: 50000 atau 20" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Minimum Belanja (Rp)</label>
                    <input type="number" name="min_purchase" value="0" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kuota Penggunaan</label>
                    <input type="number" name="quota" placeholder="Kosongi jika tanpa batas (unlimited)" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                </div>
                
                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" name="is_active" id="tambah_is_active" value="1" checked class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <label for="tambah_is_active" class="text-sm font-medium text-gray-700">Voucher Aktif</label>
                </div>
                
                <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700">Simpan Voucher</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Voucher -->
<div id="modalEdit" class="fixed inset-0 z-50 hidden bg-gray-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-hidden flex flex-col">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h3 class="font-bold text-lg text-gray-800">Edit Voucher</h3>
            <button onclick="document.getElementById('modalEdit').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="p-6 overflow-y-auto">
            <form action="<?= BASEURL ?>/admin/ubah_voucher" method="POST" class="space-y-4">
                        <?= Csrf::getInputField() ?>
                <input type="hidden" name="id" id="edit_id">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kode Voucher</label>
                    <input type="text" name="code" id="edit_code" required class="uppercase font-mono w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Diskon</label>
                        <select name="discount_type" id="edit_discount_type" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            <option value="fixed">Nominal Rp (Fixed)</option>
                            <option value="percent">Persentase (%)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Diskon</label>
                        <input type="number" name="discount_value" id="edit_discount_value" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Minimum Belanja (Rp)</label>
                    <input type="number" name="min_purchase" id="edit_min_purchase" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kuota Penggunaan</label>
                    <input type="number" name="quota" id="edit_quota" placeholder="Kosongi jika tanpa batas" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                </div>
                
                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" name="is_active" id="edit_is_active" value="1" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <label for="edit_is_active" class="text-sm font-medium text-gray-700">Voucher Aktif</label>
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
function editVoucher(data) {
    document.getElementById('edit_id').value = data.id;
    document.getElementById('edit_code').value = data.code;
    document.getElementById('edit_discount_type').value = data.discount_type;
    document.getElementById('edit_discount_value').value = data.discount_value;
    document.getElementById('edit_min_purchase').value = data.min_purchase;
    document.getElementById('edit_quota').value = data.quota;
    document.getElementById('edit_is_active').checked = data.is_active == 1;
    
    document.getElementById('modalEdit').classList.remove('hidden');
}
</script>
