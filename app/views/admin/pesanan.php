<div class="flex justify-between items-center mb-6">
    <h3 class="font-bold text-xl text-gray-800">Manajemen Pesanan (Order)</h3>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200 text-gray-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-semibold">Invoice & Tgl</th>
                    <th class="px-6 py-4 font-semibold">Penerima</th>
                    <th class="px-6 py-4 font-semibold">Total & Pembayaran</th>
                    <th class="px-6 py-4 font-semibold">Status Pesanan</th>
                    <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php if (empty($data['pesanan'])): ?>
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                        Belum ada pesanan yang masuk.
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($data['pesanan'] as $p): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-800 text-sm mb-1"><?= htmlspecialchars($p['invoice']) ?></div>
                            <div class="text-xs text-gray-500"><?= date('d M Y H:i', strtotime($p['created_at'])) ?></div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-semibold text-gray-700 text-sm mb-1"><?= htmlspecialchars($p['nama_penerima']) ?></div>
                            <div class="text-xs text-gray-500"><?= htmlspecialchars($p['telepon_penerima']) ?></div>
                            <div class="text-xs text-gray-400 mt-1 truncate max-w-[150px]" title="<?= htmlspecialchars($p['alamat_penerima']) ?>"><?= htmlspecialchars($p['kota']) ?></div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-blue-600 text-sm mb-2">Rp <?= number_format($p['total'], 0, ',', '.') ?></div>
                            <?php 
                                $payColor = $p['status_pembayaran'] === 'Sudah Bayar' ? 'bg-green-100 text-green-700' : ($p['status_pembayaran'] === 'Menunggu Konfirmasi' ? 'bg-orange-100 text-orange-700' : 'bg-red-100 text-red-700');
                            ?>
                            <span class="px-2 py-1 rounded text-xs font-medium <?= $payColor ?>"><?= htmlspecialchars($p['status_pembayaran']) ?></span>
                            <div class="text-xs text-gray-500 mt-1"><?= htmlspecialchars($p['metode_pembayaran']) ?></div>
                        </td>
                        <td class="px-6 py-4">
                            <?php 
                                $statusColor = 'bg-yellow-100 text-yellow-700';
                                if ($p['status_pesanan'] === 'Dikirim') $statusColor = 'bg-blue-100 text-blue-700';
                                elseif ($p['status_pesanan'] === 'Selesai') $statusColor = 'bg-green-100 text-green-700';
                            ?>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold <?= $statusColor ?>"><?= htmlspecialchars($p['status_pesanan']) ?></span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex flex-col items-end gap-2">
                                <button type="button" onclick="editPesanan(<?= htmlspecialchars(json_encode($p)) ?>)" class="bg-indigo-50 text-indigo-600 hover:bg-indigo-100 px-3 py-1.5 rounded-lg text-xs font-medium transition-colors w-full sm:w-auto">
                                    Update Status
                                </button>
                                <div class="flex gap-2">
                                    <?php if (!empty($p['payment_proof'])): ?>
                                    <button type="button" onclick="viewProof('<?= BASEURL ?>/public/uploads/payments/<?= htmlspecialchars($p['payment_proof']) ?>')" class="text-orange-600 hover:bg-orange-50 p-1.5 rounded transition-colors" title="Lihat Bukti Bayar">
                                        <span class="material-symbols-outlined !text-[18px]">receipt</span>
                                    </button>
                                    <?php endif; ?>
                                    <button type="button" onclick="viewDetail(<?= $p['id'] ?>)" class="text-blue-600 hover:bg-blue-50 p-1.5 rounded transition-colors" title="Lihat Detail Pesanan">
                                        <span class="material-symbols-outlined !text-[18px]">visibility</span>
                                    </button>
                                    <a href="<?= BASEURL ?>/admin/hapus_pesanan/<?= $p['id'] ?>" onclick="return confirm('Yakin ingin menghapus seluruh data pesanan ini beserta detailnya?');" class="text-red-600 hover:bg-red-50 p-1.5 rounded transition-colors" title="Hapus Pesanan">
                                        <span class="material-symbols-outlined !text-[18px]">delete</span>
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Update Status Pesanan -->
<div id="modalUpdatePesanan" class="fixed inset-0 z-50 hidden bg-gray-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg overflow-hidden flex flex-col">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h3 class="font-bold text-lg text-gray-800">Update Status Pesanan</h3>
            <button onclick="document.getElementById('modalUpdatePesanan').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="p-6">
            <form action="<?= BASEURL ?>/admin/update_pesanan" method="POST" class="space-y-4">
                        <?= Csrf::getInputField() ?>
                <input type="hidden" name="id" id="edit_pesanan_id">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Invoice</label>
                    <input type="text" id="edit_invoice" readonly class="w-full rounded-md border-gray-300 shadow-sm bg-gray-50 text-sm text-gray-600 cursor-not-allowed">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Pembayaran</label>
                    <select name="status_pembayaran" id="edit_status_pembayaran" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        <option value="Belum Bayar">Belum Bayar</option>
                        <option value="Menunggu Konfirmasi">Menunggu Konfirmasi</option>
                        <option value="Sudah Bayar">Sudah Bayar</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Pengiriman / Pesanan</label>
                    <select name="status_pesanan" id="edit_status_pesanan" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" onchange="toggleResiInput(this.value)">
                        <option value="Diproses">Diproses (Menunggu/Sedang Dikemas)</option>
                        <option value="Dikirim">Dikirim (Dalam Perjalanan)</option>
                        <option value="Selesai">Selesai (Diterima)</option>
                    </select>
                </div>
                
                <div id="resi_pengiriman_group" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Resi Pengiriman</label>
                    <input type="text" name="resi_pengiriman" id="edit_resi_pengiriman" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="Masukkan nomor resi ekspedisi...">
                    <p class="text-xs text-gray-500 mt-1">Hanya wajib diisi jika status diubah menjadi "Dikirim".</p>
                </div>
                
                <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('modalUpdatePesanan').classList.add('hidden')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Detail Pesanan -->
<div id="modalDetailPesanan" class="fixed inset-0 z-50 hidden bg-gray-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-3xl max-h-[90vh] overflow-hidden flex flex-col">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h3 class="font-bold text-lg text-gray-800">Detail Pesanan <span id="detail_invoice" class="text-blue-600"></span></h3>
            <button onclick="document.getElementById('modalDetailPesanan').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="p-6 overflow-y-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6 bg-gray-50 p-4 rounded-lg border border-gray-100">
                <div>
                    <h4 class="text-xs font-bold uppercase text-gray-500 mb-2">Informasi Penerima</h4>
                    <p class="font-semibold text-sm text-gray-800" id="detail_nama"></p>
                    <p class="text-sm text-gray-600" id="detail_telepon"></p>
                    <p class="text-sm text-gray-600 mt-1" id="detail_alamat"></p>
                    <p class="text-sm text-gray-600" id="detail_kota_kodepos"></p>
                </div>
                <div>
                    <h4 class="text-xs font-bold uppercase text-gray-500 mb-2">Informasi Pembayaran</h4>
                    <p class="text-sm text-gray-600">Metode: <span class="font-semibold" id="detail_metode"></span></p>
                    <p class="text-sm text-gray-600 mt-1">Status Bayar: <span class="px-2 py-0.5 rounded text-xs font-medium" id="detail_status_bayar"></span></p>
                    <p class="text-sm text-gray-600 mt-1">Status Pengiriman: <span class="px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-700" id="detail_status_pesanan"></span></p>
                    <p class="text-sm text-gray-600 mt-1 hidden" id="detail_resi_group">No. Resi: <span class="font-bold text-gray-800" id="detail_resi"></span></p>
                </div>
            </div>
            
            <h4 class="text-sm font-bold text-gray-800 mb-3 border-b pb-2">Item Dipesan</h4>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-gray-500">
                            <th class="px-4 py-2 font-semibold">Buku</th>
                            <th class="px-4 py-2 font-semibold text-center">Harga</th>
                            <th class="px-4 py-2 font-semibold text-center">Qty</th>
                            <th class="px-4 py-2 font-semibold text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody id="detail_items_body" class="divide-y divide-gray-100">
                        <!-- Items will be loaded here via JS -->
                    </tbody>
                    <tfoot>
                        <tr class="font-bold border-t border-gray-200">
                            <td colspan="3" class="px-4 py-3 text-right">Total Keseluruhan</td>
                            <td class="px-4 py-3 text-right text-blue-600 text-base" id="detail_total_all"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-100 flex justify-end bg-gray-50">
            <button type="button" onclick="document.getElementById('modalDetailPesanan').classList.add('hidden')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Tutup</button>
        </div>
    </div>
</div>

<script>
function editPesanan(data) {
    document.getElementById('edit_pesanan_id').value = data.id;
    document.getElementById('edit_invoice').value = data.invoice;
    document.getElementById('edit_status_pembayaran').value = data.status_pembayaran;
    document.getElementById('edit_status_pesanan').value = data.status_pesanan;
    document.getElementById('edit_resi_pengiriman').value = data.resi_pengiriman || '';
    
    toggleResiInput(data.status_pesanan);
    
    document.getElementById('modalUpdatePesanan').classList.remove('hidden');
}

function toggleResiInput(status) {
    const resiGroup = document.getElementById('resi_pengiriman_group');
    if (status === 'Dikirim' || status === 'Selesai') {
        resiGroup.classList.remove('hidden');
    } else {
        resiGroup.classList.add('hidden');
    }
}

function viewDetail(id) {
    // Tampilkan loading state jika perlu
    const tbody = document.getElementById('detail_items_body');
    tbody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-gray-500">Memuat data...</td></tr>';
    document.getElementById('modalDetailPesanan').classList.remove('hidden');
    
    // Fetch data using AJAX
    fetch('<?= BASEURL ?>/admin/detail_pesanan/' + id)
        .then(response => response.json())
        .then(res => {
            if (res.status === 'success') {
                const data = res.data;
                document.getElementById('detail_invoice').innerText = '#' + data.invoice;
                document.getElementById('detail_nama').innerText = data.nama_penerima;
                document.getElementById('detail_telepon').innerText = data.telepon_penerima;
                document.getElementById('detail_alamat').innerText = data.alamat_penerima;
                document.getElementById('detail_kota_kodepos').innerText = data.kota + ' - ' + data.kode_pos;
                
                document.getElementById('detail_metode').innerText = data.metode_pembayaran;
                
                const sb = document.getElementById('detail_status_bayar');
                sb.innerText = data.status_pembayaran;
                sb.className = data.status_pembayaran === 'Sudah Bayar' ? 'px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-700' : (data.status_pembayaran === 'Menunggu Konfirmasi' ? 'px-2 py-0.5 rounded text-xs font-medium bg-orange-100 text-orange-700' : 'px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-700');
                
                const sp = document.getElementById('detail_status_pesanan');
                sp.innerText = data.status_pesanan;
                
                const resiGroup = document.getElementById('detail_resi_group');
                if (data.resi_pengiriman) {
                    document.getElementById('detail_resi').innerText = data.resi_pengiriman;
                    resiGroup.classList.remove('hidden');
                } else {
                    resiGroup.classList.add('hidden');
                }
                
                document.getElementById('detail_total_all').innerText = 'Rp ' + parseInt(data.total).toLocaleString('id-ID');
                
                // Load items
                tbody.innerHTML = '';
                if (data.items && data.items.length > 0) {
                    data.items.forEach(item => {
                        const subtotal = parseInt(item.harga) * parseInt(item.qty);
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="h-12 w-8 bg-gray-200 rounded flex-shrink-0 overflow-hidden shadow-sm">
                                        ${item.gambar ? `<img src="<?= BASEURL ?>/public/uploads/${item.gambar}" class="w-full h-full object-cover">` : ''}
                                    </div>
                                    <div class="font-medium text-gray-800 line-clamp-2">${item.judul}</div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center text-gray-600">Rp ${parseInt(item.harga).toLocaleString('id-ID')}</td>
                            <td class="px-4 py-3 text-center text-gray-600 font-semibold">${item.qty}</td>
                            <td class="px-4 py-3 text-right text-gray-800 font-medium">Rp ${subtotal.toLocaleString('id-ID')}</td>
                        `;
                        tbody.appendChild(tr);
                    });
                } else {
                    tbody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-gray-500">Item tidak ditemukan.</td></tr>';
                }
            } else {
                alert('Gagal memuat detail pesanan: ' + res.message);
                document.getElementById('modalDetailPesanan').classList.add('hidden');
            }
        })
        .catch(err => {
            console.error(err);
            alert('Terjadi kesalahan jaringan.');
            document.getElementById('modalDetailPesanan').classList.add('hidden');
        });
}
function viewProof(url) {
    document.getElementById('proofImage').src = url;
    document.getElementById('modalProof').classList.remove('hidden');
}
</script>

<!-- Modal Lihat Bukti -->
<div id="modalProof" class="fixed inset-0 z-50 hidden bg-gray-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg overflow-hidden flex flex-col">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h3 class="font-bold text-lg text-gray-800">Bukti Pembayaran</h3>
            <button onclick="document.getElementById('modalProof').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="p-6 overflow-auto max-h-[80vh] text-center">
            <img id="proofImage" src="" alt="Bukti Transfer" class="max-w-full h-auto rounded inline-block">
        </div>
    </div>
</div>
