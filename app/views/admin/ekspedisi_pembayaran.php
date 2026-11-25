<div class="mb-6">
    <h3 class="font-bold text-xl text-gray-800">Manajemen Ekspedisi & Pembayaran</h3>
    <p class="text-sm text-gray-500">Atur opsi pengiriman dan metode pembayaran yang tersedia di halaman checkout.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

    <!-- EKSPEDISI -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-6">
            <h4 class="font-bold text-lg text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-blue-600">local_shipping</span> 
                Opsi Pengiriman
            </h4>
            <button onclick="document.getElementById('modalTambahShipping').classList.remove('hidden')" class="bg-blue-50 text-blue-600 hover:bg-blue-100 px-3 py-1.5 rounded-lg font-medium text-sm transition-colors">
                + Tambah
            </button>
        </div>

        <div class="space-y-4">
            <?php if (empty($data['shipping'])): ?>
                <p class="text-gray-500 text-sm text-center py-4">Belum ada data ekspedisi.</p>
            <?php else: ?>
                <?php foreach ($data['shipping'] as $ship): ?>
                    <div class="flex items-center justify-between p-4 border border-gray-100 rounded-lg <?= $ship['is_active'] ? 'bg-white' : 'bg-gray-50 opacity-75' ?>">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <h5 class="font-bold text-gray-800"><?= htmlspecialchars($ship['name']) ?></h5>
                                <?php if ($ship['is_active']): ?>
                                    <span class="px-2 py-0.5 bg-green-100 text-green-700 rounded text-[10px] font-bold">Aktif</span>
                                <?php else: ?>
                                    <span class="px-2 py-0.5 bg-gray-200 text-gray-600 rounded text-[10px] font-bold">Nonaktif</span>
                                <?php endif; ?>
                            </div>
                            <div class="text-sm text-gray-600 flex gap-4">
                                <span>Tarif: <strong>Rp <?= number_format($ship['cost'], 0, ',', '.') ?></strong></span>
                                <span>Estimasi: <strong><?= htmlspecialchars($ship['estimated_days']) ?></strong></span>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" onclick="editShipping(<?= htmlspecialchars(json_encode($ship)) ?>)" class="text-blue-600 hover:bg-blue-50 p-2 rounded transition-colors" title="Edit">
                                <span class="material-symbols-outlined !text-[18px]">edit</span>
                            </button>
                            <a href="<?= BASEURL ?>/admin/hapus_shipping/<?= $ship['id'] ?>" onclick="return confirm('Hapus opsi pengiriman ini?');" class="text-red-600 hover:bg-red-50 p-2 rounded transition-colors" title="Hapus">
                                <span class="material-symbols-outlined !text-[18px]">delete</span>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- PEMBAYARAN -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-6">
            <h4 class="font-bold text-lg text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-green-600">account_balance_wallet</span> 
                Metode Pembayaran
            </h4>
            <button onclick="document.getElementById('modalTambahPayment').classList.remove('hidden')" class="bg-green-50 text-green-700 hover:bg-green-100 px-3 py-1.5 rounded-lg font-medium text-sm transition-colors">
                + Tambah
            </button>
        </div>

        <div class="space-y-4">
            <?php if (empty($data['payment'])): ?>
                <p class="text-gray-500 text-sm text-center py-4">Belum ada data metode pembayaran.</p>
            <?php else: ?>
                <?php foreach ($data['payment'] as $pay): ?>
                    <div class="flex items-center justify-between p-4 border border-gray-100 rounded-lg <?= $pay['is_active'] ? 'bg-white' : 'bg-gray-50 opacity-75' ?>">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <h5 class="font-bold text-gray-800"><?= htmlspecialchars($pay['name']) ?></h5>
                                <?php if ($pay['is_active']): ?>
                                    <span class="px-2 py-0.5 bg-green-100 text-green-700 rounded text-[10px] font-bold">Aktif</span>
                                <?php else: ?>
                                    <span class="px-2 py-0.5 bg-gray-200 text-gray-600 rounded text-[10px] font-bold">Nonaktif</span>
                                <?php endif; ?>
                            </div>
                            <div class="text-sm text-gray-600">
                                <div><?= htmlspecialchars($pay['description'] ?? '') ?></div>
                                <?php if (!empty($pay['account_number'])): ?>
                                    <div class="font-mono mt-1 text-gray-800 text-xs bg-gray-100 inline-block px-2 py-0.5 rounded border border-gray-200">No. Rek: <?= htmlspecialchars($pay['account_number']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="flex gap-2 shrink-0">
                            <button type="button" onclick="editPayment(<?= htmlspecialchars(json_encode($pay)) ?>)" class="text-blue-600 hover:bg-blue-50 p-2 rounded transition-colors" title="Edit">
                                <span class="material-symbols-outlined !text-[18px]">edit</span>
                            </button>
                            <a href="<?= BASEURL ?>/admin/hapus_payment/<?= $pay['id'] ?>" onclick="return confirm('Hapus metode pembayaran ini?');" class="text-red-600 hover:bg-red-50 p-2 rounded transition-colors" title="Hapus">
                                <span class="material-symbols-outlined !text-[18px]">delete</span>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ======================= MODALS FOR SHIPPING ======================= -->
<!-- Modal Tambah Shipping -->
<div id="modalTambahShipping" class="fixed inset-0 z-50 hidden bg-gray-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md overflow-hidden flex flex-col">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h3 class="font-bold text-lg text-gray-800">Tambah Ekspedisi</h3>
            <button onclick="document.getElementById('modalTambahShipping').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="p-6">
            <form action="<?= BASEURL ?>/admin/tambah_shipping" method="POST" class="space-y-4">
                        <?= Csrf::getInputField() ?>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Layanan (Misal: JNE Reguler)</label>
                    <input type="text" name="name" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tarif (Rp)</label>
                    <input type="number" name="cost" required min="0" value="0" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Estimasi Waktu (Misal: 2-3 Hari)</label>
                    <input type="text" name="estimated_days" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                </div>
                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" name="is_active" id="ts_active" value="1" checked class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <label for="ts_active" class="text-sm font-medium text-gray-700">Aktifkan Layanan</label>
                </div>
                <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('modalTambahShipping').classList.add('hidden')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Shipping -->
<div id="modalEditShipping" class="fixed inset-0 z-50 hidden bg-gray-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md overflow-hidden flex flex-col">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h3 class="font-bold text-lg text-gray-800">Edit Ekspedisi</h3>
            <button onclick="document.getElementById('modalEditShipping').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="p-6">
            <form action="<?= BASEURL ?>/admin/ubah_shipping" method="POST" class="space-y-4">
                        <?= Csrf::getInputField() ?>
                <input type="hidden" name="id" id="es_id">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Layanan</label>
                    <input type="text" name="name" id="es_name" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tarif (Rp)</label>
                    <input type="number" name="cost" id="es_cost" required min="0" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Estimasi Waktu</label>
                    <input type="text" name="estimated_days" id="es_days" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                </div>
                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" name="is_active" id="es_active" value="1" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <label for="es_active" class="text-sm font-medium text-gray-700">Aktifkan Layanan</label>
                </div>
                <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('modalEditShipping').classList.add('hidden')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ======================= MODALS FOR PAYMENT ======================= -->
<!-- Modal Tambah Payment -->
<div id="modalTambahPayment" class="fixed inset-0 z-50 hidden bg-gray-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md overflow-hidden flex flex-col">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h3 class="font-bold text-lg text-gray-800">Tambah Metode Pembayaran</h3>
            <button onclick="document.getElementById('modalTambahPayment').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="p-6">
            <form action="<?= BASEURL ?>/admin/tambah_payment" method="POST" class="space-y-4">
                        <?= Csrf::getInputField() ?>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Metode (Misal: Bank Mandiri)</label>
                    <input type="text" name="name" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat</label>
                    <input type="text" name="description" placeholder="Misal: Verifikasi otomatis 24 jam" class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Rekening / Keterangan (Opsional)</label>
                    <input type="text" name="account_number" class="w-full font-mono rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 text-sm">
                </div>
                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" name="is_active" id="tp_active" value="1" checked class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                    <label for="tp_active" class="text-sm font-medium text-gray-700">Aktifkan Metode Ini</label>
                </div>
                <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('modalTambahPayment').classList.add('hidden')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Payment -->
<div id="modalEditPayment" class="fixed inset-0 z-50 hidden bg-gray-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md overflow-hidden flex flex-col">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h3 class="font-bold text-lg text-gray-800">Edit Metode Pembayaran</h3>
            <button onclick="document.getElementById('modalEditPayment').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="p-6">
            <form action="<?= BASEURL ?>/admin/ubah_payment" method="POST" class="space-y-4">
                        <?= Csrf::getInputField() ?>
                <input type="hidden" name="id" id="ep_id">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Metode</label>
                    <input type="text" name="name" id="ep_name" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat</label>
                    <input type="text" name="description" id="ep_desc" class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Rekening</label>
                    <input type="text" name="account_number" id="ep_acc" class="w-full font-mono rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 text-sm">
                </div>
                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" name="is_active" id="ep_active" value="1" class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                    <label for="ep_active" class="text-sm font-medium text-gray-700">Aktifkan Metode Ini</label>
                </div>
                <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('modalEditPayment').classList.add('hidden')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editShipping(data) {
    document.getElementById('es_id').value = data.id;
    document.getElementById('es_name').value = data.name;
    document.getElementById('es_cost').value = data.cost;
    document.getElementById('es_days').value = data.estimated_days;
    document.getElementById('es_active').checked = data.is_active == 1;
    document.getElementById('modalEditShipping').classList.remove('hidden');
}

function editPayment(data) {
    document.getElementById('ep_id').value = data.id;
    document.getElementById('ep_name').value = data.name;
    document.getElementById('ep_desc').value = data.description;
    document.getElementById('ep_acc').value = data.account_number;
    document.getElementById('ep_active').checked = data.is_active == 1;
    document.getElementById('modalEditPayment').classList.remove('hidden');
}
</script>
