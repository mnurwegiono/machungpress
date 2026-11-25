<!-- Welcome VIP Banner -->
<div class="relative overflow-hidden bg-gradient-to-br from-[#0f172a] via-[#1e1b4b] to-[#312e81] rounded-3xl shadow-[0_20px_50px_rgba(15,_23,_42,_0.3)] p-8 md:p-12 mb-10 flex flex-col md:flex-row items-center justify-between group">
    <!-- Premium background effects -->
    <div class="absolute -right-20 -top-20 w-[400px] h-[400px] bg-gradient-to-br from-indigo-500/30 to-purple-500/30 rounded-full blur-[80px] group-hover:scale-110 transition-transform duration-1000"></div>
    <div class="absolute -left-20 -bottom-20 w-[300px] h-[300px] bg-gradient-to-tr from-blue-500/20 to-cyan-500/20 rounded-full blur-[60px]"></div>
    
    <!-- Abstract pattern overlay -->
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 32px 32px;"></div>

    <div class="relative z-10 w-full md:w-2/3 mb-6 md:mb-0">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 backdrop-blur-md mb-4 text-xs font-semibold tracking-widest text-indigo-200 uppercase">
            <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
            Sistem Aktif & Terhubung
        </div>
        <h2 class="text-4xl md:text-5xl font-black text-white mb-4 tracking-tight leading-tight">
            Pusat Komando <br/>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-indigo-400">Ma Chung Press</span>
        </h2>
        <p class="text-indigo-100/80 text-lg max-w-xl font-light">
            Selamat datang di Ruang Kendali Eksekutif. Anda memegang kendali penuh atas manajemen buku, lalu lintas transaksi, dan antrean naskah publikasi.
        </p>
    </div>
    
    <div class="relative z-10 shrink-0">
        <a href="<?= BASEURL ?>/admin/pesanan" class="group relative inline-flex items-center justify-center px-8 py-4 font-bold text-white transition-all duration-200 bg-indigo-600 font-pj rounded-xl focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-600 hover:bg-indigo-500 shadow-[0_0_20px_rgba(79,70,229,0.4)] hover:shadow-[0_0_30px_rgba(79,70,229,0.6)] hover:-translate-y-1">
            <span class="material-symbols-outlined mr-2 transition-transform group-hover:rotate-12">local_shipping</span>
            Proses Pesanan Baru
        </a>
    </div>
</div>

<!-- Premium Stat Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <!-- Stat Card: Total Buku -->
    <div class="relative bg-white/60 backdrop-blur-xl rounded-2xl p-6 border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgb(0,0,0,0.1)] transition-all duration-300 hover:-translate-y-1 overflow-hidden group">
        <div class="absolute -right-6 -top-6 w-24 h-24 bg-gradient-to-br from-blue-400 to-indigo-500 rounded-full opacity-10 group-hover:scale-150 transition-transform duration-700"></div>
        <div class="flex items-center justify-between mb-4 relative z-10">
            <h3 class="text-gray-500 font-medium text-sm">Katalog Buku Aktif</h3>
            <div class="size-10 rounded-full bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center shadow-inner border border-blue-200">
                <span class="material-symbols-outlined text-blue-600 !text-[20px]">library_books</span>
            </div>
        </div>
        <div class="relative z-10">
            <h2 class="text-4xl font-black text-slate-800 mb-1"><?= $data['total_buku'] ?></h2>
            <p class="text-xs font-semibold text-emerald-500 flex items-center gap-1">
                <span class="material-symbols-outlined !text-[14px]">trending_up</span> Diperbarui hari ini
            </p>
        </div>
    </div>

    <!-- Stat Card: Pesanan -->
    <div class="relative bg-white/60 backdrop-blur-xl rounded-2xl p-6 border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgb(0,0,0,0.1)] transition-all duration-300 hover:-translate-y-1 overflow-hidden group">
        <div class="absolute -right-6 -top-6 w-24 h-24 bg-gradient-to-br from-emerald-400 to-teal-500 rounded-full opacity-10 group-hover:scale-150 transition-transform duration-700"></div>
        <div class="flex items-center justify-between mb-4 relative z-10">
            <h3 class="text-gray-500 font-medium text-sm">Total Transaksi</h3>
            <div class="size-10 rounded-full bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center shadow-inner border border-emerald-200">
                <span class="material-symbols-outlined text-emerald-600 !text-[20px]">shopping_cart_checkout</span>
            </div>
        </div>
        <div class="relative z-10">
            <h2 class="text-4xl font-black text-slate-800 mb-1"><?= isset($data['total_pesanan']) ? $data['total_pesanan'] : 0 ?></h2>
            <p class="text-xs font-semibold text-emerald-500 flex items-center gap-1">
                <span class="material-symbols-outlined !text-[14px]">check_circle</span> Transaksi Berhasil
            </p>
        </div>
    </div>

    <!-- Stat Card: Manuskrip -->
    <div class="relative bg-white/60 backdrop-blur-xl rounded-2xl p-6 border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgb(0,0,0,0.1)] transition-all duration-300 hover:-translate-y-1 overflow-hidden group">
        <div class="absolute -right-6 -top-6 w-24 h-24 bg-gradient-to-br from-purple-400 to-fuchsia-500 rounded-full opacity-10 group-hover:scale-150 transition-transform duration-700"></div>
        <div class="flex items-center justify-between mb-4 relative z-10">
            <h3 class="text-gray-500 font-medium text-sm">Antrean Manuskrip</h3>
            <div class="size-10 rounded-full bg-gradient-to-br from-purple-50 to-purple-100 flex items-center justify-center shadow-inner border border-purple-200">
                <span class="material-symbols-outlined text-purple-600 !text-[20px]">edit_document</span>
            </div>
        </div>
        <div class="relative z-10">
            <h2 class="text-4xl font-black text-slate-800 mb-1"><?= $data['total_manuskrip'] ?></h2>
            <p class="text-xs font-semibold text-purple-500 flex items-center gap-1">
                <span class="material-symbols-outlined !text-[14px]">history</span> Menunggu tinjauan
            </p>
        </div>
    </div>

    <!-- Stat Card: Pendapatan -->
    <div class="relative bg-gradient-to-br from-slate-900 to-slate-800 rounded-2xl p-6 border border-slate-700 shadow-[0_8px_30px_rgb(0,0,0,0.15)] hover:shadow-[0_8px_30px_rgb(0,0,0,0.25)] transition-all duration-300 hover:-translate-y-1 overflow-hidden group">
        <div class="absolute -right-6 -top-6 w-24 h-24 bg-gradient-to-br from-amber-400 to-orange-500 rounded-full opacity-20 group-hover:scale-150 transition-transform duration-700"></div>
        <div class="flex items-center justify-between mb-4 relative z-10">
            <h3 class="text-slate-300 font-medium text-sm">Omzet Pendapatan</h3>
            <div class="size-10 rounded-full bg-gradient-to-br from-amber-500/20 to-orange-500/20 flex items-center justify-center border border-amber-500/30">
                <span class="material-symbols-outlined text-amber-400 !text-[20px]">account_balance_wallet</span>
            </div>
        </div>
        <div class="relative z-10">
            <h2 class="text-2xl lg:text-3xl font-black text-white mb-1 tracking-tight">Rp <?= number_format($data['total_pendapatan'] ?? 0, 0, ',', '.') ?></h2>
            <p class="text-xs font-semibold text-amber-400 flex items-center gap-1">
                <span class="material-symbols-outlined !text-[14px]">auto_graph</span> Net Revenue
            </p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
    <!-- Chart Section -->
    <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h3 class="font-bold text-xl text-gray-800">Distribusi Konten Sistem</h3>
                <p class="text-sm text-gray-500 mt-1">Perbandingan volume data lintas modul</p>
            </div>
            <div class="bg-gray-100 px-3 py-1 rounded-full text-xs font-bold text-gray-600">LIFETIME</div>
        </div>
        <div class="relative h-[320px] w-full">
            <canvas id="contentChart"></canvas>
        </div>
    </div>
    
    <!-- Manuscript Status Pie Chart -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 flex flex-col">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h3 class="font-bold text-xl text-gray-800">Status Editorial</h3>
                <p class="text-sm text-gray-500 mt-1">Rasio proses manuskrip</p>
            </div>
            <a href="<?= BASEURL ?>/admin/editorial" class="size-8 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 hover:bg-indigo-100 transition-colors">
                <span class="material-symbols-outlined !text-[18px]">arrow_forward</span>
            </a>
        </div>
        <div class="relative flex-1 w-full flex justify-center items-center min-h-[250px]">
            <canvas id="manuskripChart"></canvas>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('contentChart').getContext('2d');
        
        // Data dari PHP
        const totalBuku = <?= $data['total_buku'] ?>;
        const totalBerita = <?= $data['total_berita'] ?>;
        const totalManuskrip = <?= $data['total_manuskrip'] ?>;
        const totalPesanan = <?= isset($data['total_pesanan']) ? $data['total_pesanan'] : 0 ?>;
        
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Buku', 'Berita', 'Manuskrip', 'Pesanan'],
                datasets: [{
                    label: 'Jumlah',
                    data: [totalBuku, totalBerita, totalManuskrip, totalPesanan],
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.8)', // blue-500
                        'rgba(249, 115, 22, 0.8)', // orange-500
                        'rgba(168, 85, 247, 0.8)', // purple-500
                        'rgba(34, 197, 94, 0.8)'   // green-500
                    ],
                    borderRadius: 8,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(17, 24, 39, 0.9)',
                        padding: 12,
                        titleFont: { size: 13, family: "'Open Sans', sans-serif" },
                        bodyFont: { size: 14, weight: 'bold', family: "'Open Sans', sans-serif" },
                        callbacks: {
                            label: function(context) {
                                return ' ' + context.parsed.y + ' Item';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(243, 244, 246, 1)', // gray-100
                            drawBorder: false,
                        },
                        ticks: {
                            font: { family: "'Open Sans', sans-serif" },
                            color: '#6b7280',
                            stepSize: 1
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false,
                        },
                        ticks: {
                            font: { family: "'Open Sans', sans-serif", weight: '500' },
                            color: '#4b5563'
                        }
                    }
                }
            }
            }
        });

        // Manuskrip Pie Chart
        const manuskripStatusData = <?= json_encode($data['manuskrip_status'] ?? []) ?>;
        const statusLabels = Object.keys(manuskripStatusData);
        const statusCounts = Object.values(manuskripStatusData);
        
        // Define colors based on status
        const statusColors = statusLabels.map(status => {
            if (status === 'Pending') return 'rgba(234, 179, 8, 0.8)'; // yellow-500
            if (status === 'Dalam Review' || status === 'Perlu Revisi') return 'rgba(59, 130, 246, 0.8)'; // blue-500
            if (status === 'Diterima') return 'rgba(34, 197, 94, 0.8)'; // green-500
            if (status === 'Ditolak') return 'rgba(239, 68, 68, 0.8)'; // red-500
            return 'rgba(156, 163, 175, 0.8)'; // gray-400
        });

        const ctxPie = document.getElementById('manuskripChart').getContext('2d');
        new Chart(ctxPie, {
            type: 'doughnut',
            data: {
                labels: statusLabels.length > 0 ? statusLabels : ['Tidak ada data'],
                datasets: [{
                    data: statusCounts.length > 0 ? statusCounts : [1],
                    backgroundColor: statusCounts.length > 0 ? statusColors : ['rgba(229, 231, 235, 1)'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            font: { family: "'Open Sans', sans-serif", size: 12 },
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        enabled: statusCounts.length > 0,
                        backgroundColor: 'rgba(17, 24, 39, 0.9)',
                        padding: 12,
                        titleFont: { size: 13, family: "'Open Sans', sans-serif" },
                        bodyFont: { size: 14, weight: 'bold', family: "'Open Sans', sans-serif" }
                    }
                }
            }
        });
    });
</script>
