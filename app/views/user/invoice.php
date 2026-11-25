<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Invoice <?= htmlspecialchars($data['pesanan']['invoice']) ?> - Ma Chung Press</title>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #f3f4f6;
            color: #1f2937;
        }
        @media print {
            body {
                background-color: white;
            }
            .print-hide {
                display: none !important;
            }
            .print-container {
                box-shadow: none !important;
                max-width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }
        }
    </style>
</head>
<body class="py-10">

<div class="max-w-3xl mx-auto">
    <!-- Print Actions -->
    <div class="flex justify-end mb-4 print-hide gap-3">
        <a href="<?= BASEURL ?>/user/profil" class="px-4 py-2 bg-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-300 transition-colors">
            Kembali
        </a>
        <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M5 1a2 2 0 0 0-2 2v1h10V3a2 2 0 0 0-2-2H5zm6 8H5a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1z"/><path d="M0 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-1v-2a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v2H2a2 2 0 0 1-2-2V7zm2.5 1a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/></svg>
            Cetak Invoice
        </button>
    </div>

    <!-- Invoice Content -->
    <div class="bg-white p-8 md:p-12 rounded-xl shadow-md print-container">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center border-b border-gray-200 pb-6 mb-6">
            <div class="mb-4 md:mb-0">
                <h1 class="text-3xl font-black text-gray-900 mb-1">INVOICE</h1>
                <p class="text-gray-500 font-medium tracking-wider">#<?= htmlspecialchars($data['pesanan']['invoice']) ?></p>
            </div>
            <div class="text-left md:text-right">
                <h2 class="text-xl font-bold text-blue-800">Ma Chung Press</h2>
                <p class="text-sm text-gray-500 mt-1">Universitas Ma Chung<br>Villa Puncak Tidar N-01, Malang<br>Jawa Timur, Indonesia</p>
            </div>
        </div>

        <!-- Info -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 mb-8">
            <div>
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Ditagihkan Kepada:</h3>
                <p class="font-bold text-gray-800 text-lg"><?= htmlspecialchars($data['user']['nama']) ?></p>
                <p class="text-gray-600 text-sm mt-1"><?= htmlspecialchars($data['user']['email']) ?></p>
                <p class="text-gray-600 text-sm"><?= htmlspecialchars($data['user']['telepon']) ?></p>
                <p class="text-gray-600 text-sm mt-2"><?= nl2br(htmlspecialchars($data['pesanan']['alamat_pengiriman'] ?? $data['user']['alamat'])) ?></p>
            </div>
            <div class="sm:text-right">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Detail Transaksi:</h3>
                <table class="w-full sm:w-auto sm:ml-auto text-sm text-gray-600">
                    <tr>
                        <td class="pb-1 pr-4 font-medium">Tanggal Pembelian</td>
                        <td class="pb-1 font-bold text-gray-800"><?= date('d F Y', strtotime($data['pesanan']['created_at'])) ?></td>
                    </tr>
                    <tr>
                        <td class="pb-1 pr-4 font-medium">Status Pembayaran</td>
                        <td class="pb-1 font-bold text-green-600"><?= htmlspecialchars($data['pesanan']['status_pembayaran']) ?></td>
                    </tr>
                    <tr>
                        <td class="pb-1 pr-4 font-medium">Metode Pembayaran</td>
                        <td class="pb-1 font-bold text-gray-800"><?= htmlspecialchars($data['pesanan']['metode_pembayaran']) ?></td>
                    </tr>
                    <tr>
                        <td class="pr-4 font-medium">Status Pesanan</td>
                        <td class="font-bold text-blue-600"><?= htmlspecialchars($data['pesanan']['status_pesanan']) ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Table -->
        <div class="mb-8 overflow-hidden rounded-lg border border-gray-200">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold tracking-wider">
                    <tr>
                        <th class="px-4 py-3 border-b">Buku</th>
                        <th class="px-4 py-3 border-b text-center">Harga Satuan</th>
                        <th class="px-4 py-3 border-b text-center">Kuantitas</th>
                        <th class="px-4 py-3 border-b text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                    <?php foreach ($data['items'] as $item): ?>
                    <tr>
                        <td class="px-4 py-4 font-medium text-gray-900"><?= htmlspecialchars($item['judul']) ?></td>
                        <td class="px-4 py-4 text-center">Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                        <td class="px-4 py-4 text-center"><?= $item['qty'] ?></td>
                        <td class="px-4 py-4 text-right font-bold">Rp <?= number_format($item['harga'] * $item['qty'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Totals -->
        <div class="flex justify-end border-t border-gray-200 pt-6">
            <table class="text-sm text-gray-600 w-full sm:w-1/2">
                <tr>
                    <td class="pb-3 pr-4 font-bold text-lg text-gray-800 uppercase">Total Pembayaran</td>
                    <td class="pb-3 text-right font-black text-xl text-blue-700">Rp <?= number_format($data['pesanan']['total'], 0, ',', '.') ?></td>
                </tr>
            </table>
        </div>

        <!-- Footer -->
        <div class="mt-12 pt-8 border-t border-gray-100 text-center text-gray-400 text-sm">
            <p>Terima kasih telah berbelanja di Ma Chung Press.</p>
            <p class="mt-1">Invoice ini sah dan diproses secara komputerisasi.</p>
        </div>
    </div>
</div>

</body>
</html>
