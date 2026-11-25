<div class="flex justify-between items-center mb-6">
    <h3 class="font-bold text-xl text-gray-800">Manajemen Live Events</h3>
    <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium text-sm flex items-center gap-2 transition-colors shadow">
        <span class="material-symbols-outlined !text-[20px]">add</span> Buat Acara Baru
    </button>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200 text-gray-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-semibold">Judul Acara</th>
                    <th class="px-6 py-4 font-semibold">Jadwal</th>
                    <th class="px-6 py-4 font-semibold">Status</th>
                    <th class="px-6 py-4 font-semibold">Tautan Buku</th>
                    <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php foreach ($data['events'] as $e): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-800 text-sm mb-1"><?= htmlspecialchars($e['judul']) ?></div>
                        <div class="text-xs text-gray-500">Tipe: <?= htmlspecialchars($e['tipe_event']) ?></div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-800"><?= date('d M Y', strtotime($e['tanggal_mulai'])) ?></div>
                        <div class="text-xs text-gray-500"><?= date('H:i', strtotime($e['waktu_mulai'])) ?> WIB</div>
                    </td>
                    <td class="px-6 py-4">
                        <?php if ($e['status'] == 'Live'): ?>
                            <span class="inline-flex items-center gap-1.5 py-1 px-2.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-600 animate-pulse"></span>
                                Live Now
                            </span>
                        <?php elseif ($e['status'] == 'Upcoming'): ?>
                            <span class="inline-flex items-center gap-1.5 py-1 px-2.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                                Upcoming
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1.5 py-1 px-2.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                <span class="w-1.5 h-1.5 rounded-full bg-gray-600"></span>
                                Ended
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        <?= $e['related_book_id'] ? htmlspecialchars($e['book_judul']) : '<span class="text-gray-400 italic">Tidak ada buku terkait</span>' ?>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="<?= BASEURL ?>/admin/hapus_live/<?= $e['id'] ?>" onclick="return confirm('Yakin ingin menghapus acara ini?');" class="text-red-600 hover:bg-red-50 p-2 rounded transition-colors" title="Hapus">
                                <span class="material-symbols-outlined !text-[20px]">delete</span>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($data['events'])): ?>
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                        Belum ada jadwal Live Event.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Live Event -->
<div id="modalTambah" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>
    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center p-6 border-b border-gray-100 sticky top-0 bg-white z-10">
                <h3 class="font-bold text-xl text-gray-800">Buat Acara Baru</h3>
                <button onclick="document.getElementById('modalTambah').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            
            <form action="<?= BASEURL ?>/admin/tambah_live" method="POST" class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul Acara</label>
                        <input type="text" name="judul" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Event</label>
                        <select name="tipe_event" class="w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 text-sm">
                            <option value="Bedah Buku">Bedah Buku</option>
                            <option value="Peluncuran">Peluncuran Buku</option>
                            <option value="Seminar">Seminar / Lokakarya</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status Penayangan</label>
                        <select name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 text-sm">
                            <option value="Upcoming">Upcoming (Akan Datang)</option>
                            <option value="Live">Live (Sedang Berlangsung)</option>
                            <option value="Ended">Ended (Selesai)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" required value="<?= date('Y-m-d') ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Mulai (WIB)</label>
                        <input type="time" name="waktu_mulai" required value="10:00" class="w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tautan Embed Video (Contoh: https://www.youtube.com/embed/xxxxx)</label>
                        <input type="url" name="video_url" class="w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 text-sm" placeholder="https://www.youtube.com/embed/...">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tautkan dengan Buku (Opsional)</label>
                        <select name="related_book_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 text-sm">
                            <option value="">-- Tidak ada buku terkait --</option>
                            <?php foreach($data['books'] as $b): ?>
                                <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['judul']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Acara</label>
                        <textarea name="deskripsi" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 text-sm"></textarea>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">Simpan Acara</button>
                </div>
            </form>
        </div>
    </div>
</div>
