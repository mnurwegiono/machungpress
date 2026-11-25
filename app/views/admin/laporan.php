<style>
@media print {
    /* Hide sidebar and top elements */
    aside, nav, .print-hide, .hamburger-btn, header {
        display: none !important;
    }
    
    /* Make main content take full width */
    main, .ml-64 {
        margin-left: 0 !important;
        width: 100% !important;
        padding: 0 !important;
    }

    /* Remove background colors for cleaner print */
    body {
        background-color: white !important;
    }
    
    .print-container {
        padding: 20px !important;
    }

    .shadow-sm {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }
}
</style>

<div class="print-container">
    <div class="flex justify-between items-center mb-6 print-hide">
        <h3 class="font-bold text-xl text-gray-800">Laporan Penjualan</h3>
        <div class="flex gap-2">
            <a href="<?= BASEURL ?>/admin/laporan_csv?start_date=<?= $data['start_date'] ?>&end_date=<?= $data['end_date'] ?>" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium text-sm flex items-center gap-2 transition-colors">
                <span class="material-symbols-outlined !text-[20px]">download</span> Export CSV
            </a>
            <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium text-sm flex items-center gap-2 transition-colors">
                <span class="material-symbols-outlined !text-[20px]">print</span> Cetak Laporan
            </button>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100 mb-6 print-hide">
        <form action="<?= BASEURL ?>/admin/laporan" method="GET" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" value="<?= $data['start_date'] ?>" class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Akhir</label>
                <input type="date" name="end_date" value="<?= $data['end_date'] ?>" class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
            </div>
            <div>
                <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">Terapkan Filter</button>
            </div>
        </form>
    </div>

    <!-- Header for Print -->
    <div class="hidden print:block mb-8 text-center border-b pb-4">
        <h1 class="text-2xl font-bold uppercase">Laporan Penjualan Ma Chung Press</h1>
        <p class="text-gray-600">Periode: <?= date('d M Y', strtotime($data['start_date'])) ?> - <?= date('d M Y', strtotime($data['end_date'])) ?></p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col justify-center">
            <div class="text-gray-500 text-sm font-semibold mb-1">Total Pendapatan</div>
            <div class="text-3xl font-bold text-gray-800">Rp <?= number_format($data['statistik']['total_pendapatan'] ?? 0, 0, ',', '.') ?></div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col justify-center">
            <div class="text-gray-500 text-sm font-semibold mb-1">Jumlah Transaksi</div>
            <div class="text-3xl font-bold text-gray-800"><?= number_format($data['statistik']['total_pesanan'] ?? 0) ?></div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col justify-center">
            <div class="text-gray-500 text-sm font-semibold mb-1">Rata-rata Transaksi</div>
            <div class="text-3xl font-bold text-gray-800">Rp <?= number_format($data['statistik']['rata_rata'] ?? 0, 0, ',', '.') ?></div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 text-sm">
                        <th class="px-6 py-4 font-semibold">No. Pesanan</th>
                        <th class="px-6 py-4 font-semibold">Tanggal</th>
                        <th class="px-6 py-4 font-semibold">Nama Pembeli</th>
                        <th class="px-6 py-4 font-semibold text-right">Total Transaksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if (empty($data['laporan'])): ?>
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                Tidak ada data transaksi pada periode ini.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($data['laporan'] as $row): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-800">#<?= str_pad($row['id'], 5, '0', STR_PAD_LEFT) ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                                <td class="px-6 py-4 text-sm text-gray-800"><?= htmlspecialchars($row['pembeli'] ?? 'Tamu/Dihapus') ?></td>
                                <td class="px-6 py-4 text-sm font-bold text-gray-900 text-right">Rp <?= number_format($row['total'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <!-- Grand Total Row for Table -->
                        <tr class="bg-gray-50 font-bold border-t-2 border-gray-300">
                            <td colspan="3" class="px-6 py-4 text-right text-gray-800">TOTAL KESELURUHAN:</td>
                            <td class="px-6 py-4 text-right text-gray-900">Rp <?= number_format($data['statistik']['total_pendapatan'] ?? 0, 0, ',', '.') ?></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Print Footer -->
    <div class="hidden print:block mt-12 pt-8 text-sm">
        <div class="flex justify-end">
            <div class="text-center w-48">
                <p class="mb-16">Mengetahui,</p>
                <p class="font-bold border-b border-gray-400 pb-1">Administrator</p>
                <p class="mt-1 text-gray-500">Ma Chung Press</p>
            </div>
        </div>
    </div>
</div>
