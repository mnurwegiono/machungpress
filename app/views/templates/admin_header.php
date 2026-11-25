<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title><?= isset($data['title']) ? $data['title'] : 'Admin Panel' ?></title>
    
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Open Sans', sans-serif; background-color: #f3f4f6; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 1; vertical-align: middle; }
    </style>
</head>
<body class="text-gray-800 antialiased flex h-screen overflow-hidden">

<!-- Sidebar -->
<aside id="sidebar" class="w-64 bg-slate-900 text-white flex flex-col fixed inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0 md:ml-0 transition-all duration-300 ease-in-out z-50 shadow-2xl">
    <div class="h-16 flex items-center justify-between px-6 border-b border-white/10 shrink-0 bg-slate-950">
        <span class="font-bold text-lg tracking-wide text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-400">Super Admin</span>
        <button id="closeSidebar" class="md:hidden text-gray-400 hover:text-white">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>
    <nav class="flex-1 overflow-y-auto py-4">
        <ul class="space-y-1">
            <li>
                <a href="<?= BASEURL ?>/admin" class="flex items-center gap-3 px-6 py-3 transition-all duration-200 <?= (strpos($_SERVER['REQUEST_URI'], '/admin') !== false && strpos($_SERVER['REQUEST_URI'], '/admin/buku') === false && strpos($_SERVER['REQUEST_URI'], '/admin/berita') === false && strpos($_SERVER['REQUEST_URI'], '/admin/editorial') === false && strpos($_SERVER['REQUEST_URI'], '/admin/pengguna') === false) ? 'bg-gradient-to-r from-blue-600/20 to-transparent border-l-4 border-blue-500 text-blue-400' : 'text-slate-300 hover:bg-white/5 hover:text-white' ?>">
                    <span class="material-symbols-outlined">dashboard</span> Dasbor
                </a>
            </li>
            <li>
                <a href="<?= BASEURL ?>/admin/buku" class="flex items-center gap-3 px-6 py-3 transition-all duration-200 <?= strpos($_SERVER['REQUEST_URI'], '/admin/buku') !== false ? 'bg-gradient-to-r from-blue-600/20 to-transparent border-l-4 border-blue-500 text-blue-400' : 'text-slate-300 hover:bg-white/5 hover:text-white' ?>">
                    <span class="material-symbols-outlined">menu_book</span> Manajemen Buku
                </a>
            </li>
            <li>
                <a href="<?= BASEURL ?>/admin/pesanan" class="flex items-center gap-3 px-6 py-3 transition-all duration-200 <?= strpos($_SERVER['REQUEST_URI'], '/admin/pesanan') !== false ? 'bg-gradient-to-r from-blue-600/20 to-transparent border-l-4 border-blue-500 text-blue-400' : 'text-slate-300 hover:bg-white/5 hover:text-white' ?>">
                    <span class="material-symbols-outlined">receipt_long</span> Pesanan Toko
                </a>
            </li>
            <li>
                <a href="<?= BASEURL ?>/admin/laporan" class="flex items-center gap-3 px-6 py-3 transition-all duration-200 <?= strpos($_SERVER['REQUEST_URI'], '/admin/laporan') !== false ? 'bg-gradient-to-r from-blue-600/20 to-transparent border-l-4 border-blue-500 text-blue-400' : 'text-slate-300 hover:bg-white/5 hover:text-white' ?>">
                    <span class="material-symbols-outlined">bar_chart</span> Laporan Penjualan
                </a>
            </li>
            <li>
                <a href="<?= BASEURL ?>/admin/berita" class="flex items-center gap-3 px-6 py-3 transition-all duration-200 <?= strpos($_SERVER['REQUEST_URI'], '/admin/berita') !== false ? 'bg-gradient-to-r from-blue-600/20 to-transparent border-l-4 border-blue-500 text-blue-400' : 'text-slate-300 hover:bg-white/5 hover:text-white' ?>">
                    <span class="material-symbols-outlined">article</span> Berita & Artikel
                </a>
            </li>
            <li>
                <a href="<?= BASEURL ?>/admin/editorial" class="flex items-center gap-3 px-6 py-3 transition-all duration-200 <?= strpos($_SERVER['REQUEST_URI'], '/admin/editorial') !== false ? 'bg-gradient-to-r from-blue-600/20 to-transparent border-l-4 border-blue-500 text-blue-400' : 'text-slate-300 hover:bg-white/5 hover:text-white' ?>">
                    <span class="material-symbols-outlined">edit_document</span> Editorial (Manuskrip)
                </a>
            </li>
            <li>
                <a href="<?= BASEURL ?>/admin/live" class="flex items-center gap-3 px-6 py-3 transition-all duration-200 <?= strpos($_SERVER['REQUEST_URI'], '/admin/live') !== false ? 'bg-gradient-to-r from-red-600/20 to-transparent border-l-4 border-red-500 text-red-400' : 'text-slate-300 hover:bg-white/5 hover:text-white' ?>">
                    <span class="material-symbols-outlined">sensors</span> Live Events
                </a>
            </li>
            <li>
                <a href="<?= BASEURL ?>/admin/kategori" class="flex items-center gap-3 px-6 py-3 transition-all duration-200 <?= strpos($_SERVER['REQUEST_URI'], '/admin/kategori') !== false ? 'bg-gradient-to-r from-blue-600/20 to-transparent border-l-4 border-blue-500 text-blue-400' : 'text-slate-300 hover:bg-white/5 hover:text-white' ?>">
                    <span class="material-symbols-outlined">category</span> Kategori
                </a>
            </li>
            <li>
                <a href="<?= BASEURL ?>/admin/pengguna" class="flex items-center gap-3 px-6 py-3 transition-all duration-200 <?= strpos($_SERVER['REQUEST_URI'], '/admin/pengguna') !== false ? 'bg-gradient-to-r from-blue-600/20 to-transparent border-l-4 border-blue-500 text-blue-400' : 'text-slate-300 hover:bg-white/5 hover:text-white' ?>">
                    <span class="material-symbols-outlined">group</span> Manajemen Pengguna
                </a>
            </li>
            <li>
                <a href="<?= BASEURL ?>/admin/pengaturan" class="flex items-center gap-3 px-6 py-3 transition-all duration-200 <?= strpos($_SERVER['REQUEST_URI'], '/admin/pengaturan') !== false ? 'bg-gradient-to-r from-blue-600/20 to-transparent border-l-4 border-blue-500 text-blue-400' : 'text-slate-300 hover:bg-white/5 hover:text-white' ?>">
                    <span class="material-symbols-outlined">settings</span> Pengaturan Sistem
                </a>
            </li>
            <li>
                <a href="<?= BASEURL ?>/admin/banner" class="flex items-center gap-3 px-6 py-3 transition-all duration-200 <?= strpos($_SERVER['REQUEST_URI'], '/admin/banner') !== false ? 'bg-gradient-to-r from-blue-600/20 to-transparent border-l-4 border-blue-500 text-blue-400' : 'text-slate-300 hover:bg-white/5 hover:text-white' ?>">
                    <span class="material-symbols-outlined">view_carousel</span> Manajemen Banner
                </a>
            </li>
            <li>
                <a href="<?= BASEURL ?>/admin/voucher" class="flex items-center gap-3 px-6 py-3 transition-all duration-200 <?= strpos($_SERVER['REQUEST_URI'], '/admin/voucher') !== false ? 'bg-gradient-to-r from-blue-600/20 to-transparent border-l-4 border-blue-500 text-blue-400' : 'text-slate-300 hover:bg-white/5 hover:text-white' ?>">
                    <span class="material-symbols-outlined">local_activity</span> Manajemen Voucher
                </a>
            </li>
            <li>
                <a href="<?= BASEURL ?>/admin/ekspedisi_pembayaran" class="flex items-center gap-3 px-6 py-3 transition-all duration-200 <?= strpos($_SERVER['REQUEST_URI'], '/admin/ekspedisi_pembayaran') !== false ? 'bg-gradient-to-r from-blue-600/20 to-transparent border-l-4 border-blue-500 text-blue-400' : 'text-slate-300 hover:bg-white/5 hover:text-white' ?>">
                    <span class="material-symbols-outlined">local_shipping</span> Ekspedisi & Bayar
                </a>
            </li>
            <li>
                <?php
                    $unreadCount = 0;
                    if (class_exists('Message_model')) {
                        $msgModel = new Message_model();
                    } else {
                        require_once 'app/models/Message_model.php';
                        $msgModel = new Message_model();
                    }
                    $unreadCount = $msgModel->getUnreadCount();
                ?>
                <a href="<?= BASEURL ?>/admin/pesan" class="flex items-center justify-between px-6 py-3 transition-all duration-200 <?= strpos($_SERVER['REQUEST_URI'], '/admin/pesan') !== false ? 'bg-gradient-to-r from-blue-600/20 to-transparent border-l-4 border-blue-500 text-blue-400' : 'text-slate-300 hover:bg-white/5 hover:text-white' ?>">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined">forum</span> Kotak Masuk
                    </div>
                    <?php if ($unreadCount > 0): ?>
                        <span class="bg-blue-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full"><?= $unreadCount ?></span>
                    <?php endif; ?>
                </a>
            </li>
        </ul>
    </nav>
    <div class="p-4 border-t border-white/10 bg-slate-950">
        <a href="<?= BASEURL ?>/user/logout" class="flex items-center gap-2 text-red-400 hover:text-red-300 w-full px-2 py-2 transition-colors duration-200 rounded-lg hover:bg-red-400/10">
            <span class="material-symbols-outlined">logout</span> Keluar
        </a>
    </div>
</aside>

<!-- Overlay -->
<div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden transition-opacity"></div>

<!-- Main Content Area -->
<div class="flex-1 flex flex-col h-screen overflow-hidden bg-slate-50 relative">
    <!-- Topbar -->
    <header class="h-16 bg-white/80 backdrop-blur-md border-b border-gray-200 flex items-center justify-between px-4 md:px-8 shrink-0 z-10 sticky top-0">
        <div class="flex items-center gap-4">
            <button id="openSidebar" class="text-gray-500 hover:text-gray-800 transition-colors p-2 rounded-lg hover:bg-gray-100"><span class="material-symbols-outlined">menu</span></button>
            <h2 class="font-semibold text-xl text-gray-800 tracking-tight"><?= isset($data['title']) ? $data['title'] : 'Dasbor' ?></h2>
        </div>
        <div class="flex items-center gap-4 md:gap-6">
            <a href="<?= BASEURL ?>" target="_blank" class="hidden md:flex text-sm font-medium text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 px-4 py-2 rounded-full transition-all items-center gap-1">
                <span class="material-symbols-outlined !text-[18px]">open_in_new</span> Lihat Situs
            </a>
            <div class="flex items-center gap-3 pl-4 md:pl-6 border-l border-gray-200">
                <div class="flex flex-col items-end hidden md:flex">
                    <span class="text-sm font-bold text-gray-800">Admin</span>
                    <span class="text-xs text-gray-500">Super Administrator</span>
                </div>
                <div class="size-10 rounded-full bg-gradient-to-tr from-blue-600 to-purple-600 text-white flex items-center justify-center font-bold text-lg shadow-md ring-2 ring-white cursor-pointer hover:scale-105 transition-transform">
                    A
                </div>
            </div>
        </div>
    </header>

    <!-- Content Scrollable -->
    <main class="flex-1 overflow-y-auto p-4 md:p-8">
        <?php Flasher::flash(); ?>
