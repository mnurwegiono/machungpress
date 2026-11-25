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
        <h3 class="font-bold text-xl text-gray-800">Laporan Manuskrip</h3>
        <div class="flex gap-2">
            <a href="<?= BASEURL ?>/admin/laporan_manuskrip?export=csv&start_date=<?= $data['start_date'] ?>&end_date=<?= $data['end_date'] ?>" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium text-sm flex items-center gap-2 transition-colors">
                <span class="material-symbols-outlined !text-[20px]">download</span> Export CSV
            </a>
            <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium text-sm flex items-center gap-2 transition-colors">
                <span class="material-symbols-outlined !text-[20px]">print</span> Cetak Laporan
            </button>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100 mb-6 print-hide">
        <form action="<?= BASEURL ?>/admin/laporan_manuskrip" method="GET" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Masuk (Mulai)</label>
                <input type="date" name="start_date" value="<?= $data['start_date'] ?>" class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Masuk (Akhir)</label>
                <input type="date" name="end_date" value="<?= $data['end_date'] ?>" class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
            </div>
            <div>
                <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">Terapkan Filter</button>
            </div>
        </form>
    </div>

    <!-- Header for Print -->
    <div class="hidden print:block mb-8 text-center border-b pb-4">
        <h1 class="text-2xl font-bold uppercase">Laporan Penerimaan Manuskrip Ma Chung Press</h1>
        <p class="text-gray-600">Periode Masuk: <?= date('d M Y', strtotime($data['start_date'])) ?> - <?= date('d M Y', strtotime($data['end_date'])) ?></p>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 text-sm">
                        <th class="px-6 py-4 font-semibold">Tgl Masuk</th>
                        <th class="px-6 py-4 font-semibold">Judul Naskah</th>
                        <th class="px-6 py-4 font-semibold">Penulis</th>
                        <th class="px-6 py-4 font-semibold">Kategori</th>
                        <th class="px-6 py-4 font-semibold">Status Saat Ini</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if (empty($data['laporan'])): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                Tidak ada data manuskrip yang masuk pada periode ini.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($data['laporan'] as $row): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-600 whitespace-nowrap"><?= date('d/m/Y', strtotime($row['created_at'])) ?></td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-800"><?= htmlspecialchars($row['judul']) ?></td>
                                <td class="px-6 py-4 text-sm text-gray-800"><?= htmlspecialchars($row['nama_penulis']) ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?= htmlspecialchars($row['kategori']) ?></td>
                                <td class="px-6 py-4 text-sm font-bold">
                                    <?php
                                    $statusColor = 'text-gray-600';
                                    if ($row['status'] == 'Pending') $statusColor = 'text-yellow-600';
                                    if ($row['status'] == 'Dalam Review' || $row['status'] == 'Perlu Revisi') $statusColor = 'text-blue-600';
                                    if ($row['status'] == 'Diterima') $statusColor = 'text-green-600';
                                    if ($row['status'] == 'Ditolak') $statusColor = 'text-red-600';
                                    ?>
                                    <span class="<?= $statusColor ?>"><?= $row['status'] ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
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
                <p class="font-bold border-b border-gray-400 pb-1">Administrator Editorial</p>
                <p class="mt-1 text-gray-500">Ma Chung Press</p>
            </div>
        </div>
    </div>
</div>
