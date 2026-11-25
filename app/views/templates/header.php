<?php
require_once __DIR__ . '/../../models/Setting_model.php';
$settingModel = new Setting_model();
$globalSettings = $settingModel->getAllSettings();
$siteTitle = $globalSettings['site_title'] ?? 'Ma Chung Press';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <link rel="manifest" href="<?= BASEURL ?>/public/manifest.json">
    <meta name="theme-color" content="#0a264a">
    <link rel="apple-touch-icon" href="<?= BASEURL ?>/public/img/icon-192x192.png">
    
    <!-- SEO & Open Graph Meta Tags -->
    <?php
    $pageTitle = isset($data['title']) ? $data['title'] : $siteTitle;
    $metaDesc = isset($data['meta_desc']) ? $data['meta_desc'] : 'Ma Chung Press - Penerbitan buku dan jurnal akademik berkualitas dari Universitas Ma Chung.';
    $metaImage = isset($data['meta_image']) ? $data['meta_image'] : BASEURL . '/public/img/default_meta.jpg'; // We can just fallback to a generic URL
    $metaUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
    ?>
    <title><?= $pageTitle ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDesc) ?>">
    
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($metaDesc) ?>">
    <meta property="og:image" content="<?= htmlspecialchars($metaImage) ?>">
    <meta property="og:url" content="<?= htmlspecialchars($metaUrl) ?>">
    <meta property="og:type" content="website">
    
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($pageTitle) ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($metaDesc) ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars($metaImage) ?>">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        "ugm-blue": "#0a264a",
                        "ugm-red": "#cc0000",
                        "ugm-gray": "#f5f5f5",
                        "ugm-text": "#333333"
                    },
                    fontFamily: {
                        "sans": ["Open Sans", "sans-serif"],
                        "serif": ["Playfair Display", "serif"]
                    }
                }
            }
        }
    </script>
    
    <!-- Custom CSS for UGM Press Style Ribbons and Layouts -->
    <style>
        body {
            background-color: #f4f6f9; /* Light grey background similar to reference */
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            vertical-align: middle;
        }
        
        /* Ribbon Styles for Books */
        .book-card-container {
            position: relative;
            background: #fff;
        }
        .ribbon-wrapper {
            width: 85px;
            height: 88px;
            overflow: hidden;
            position: absolute;
            top: -3px;
            right: -3px;
            z-index: 10;
        }
        .ribbon {
            font: bold 11px Sans-Serif;
            color: #fff;
            text-align: center;
            transform: rotate(45deg);
            position: relative;
            padding: 7px 0;
            left: -5px;
            top: 15px;
            width: 120px;
            background-color: #b30000;
            box-shadow: 0px 0px 3px rgba(0,0,0,0.3);
            letter-spacing: 0.5px;
        }
        
        /* Book Title specific styling */
        .book-title-classic {
            font-family: 'Open Sans', sans-serif;
            font-size: 13px;
            font-weight: 700;
            color: #1a2a3a;
            text-transform: uppercase;
            line-height: 1.4;
            margin-bottom: 8px;
            letter-spacing: 0.3px;
        }
        
        /* Float WhatsApp Button */
        .float-wa {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 40px;
            right: 40px;
            background-color: #25d366;
            color: #FFF;
            border-radius: 50px;
            text-align: center;
            font-size: 30px;
            box-shadow: 2px 2px 10px rgba(0,0,0,0.3);
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }
        .float-wa:hover {
            transform: scale(1.1);
            background-color: #1ebe57;
        }
    </style>
</head>
<body class="text-ugm-text font-sans antialiased flex flex-col min-h-screen">
<?php Flasher::flash(); ?>

<!-- Top Bar (Dark Blue) -->
<div class="bg-[#1a2f4c] text-gray-300 text-[13px]">
    <div class="max-w-[1240px] mx-auto px-4 flex justify-between items-center h-10">
        <!-- Left Side Links -->
        <div class="hidden lg:flex space-x-4">
            <a href="<?= BASEURL ?>" class="hover:text-white transition-colors">Home</a>
            <a href="<?= BASEURL ?>/halaman/tentang" class="hover:text-white transition-colors">Profile</a>
            <a href="<?= BASEURL ?>/buku" class="hover:text-white transition-colors">Penerbitan</a>
            <a href="<?= BASEURL ?>/berita" class="hover:text-white transition-colors">Berita Ma Chung Press</a>
            <a href="<?= BASEURL ?>/halaman/faq" class="hover:text-white transition-colors">Cara Belanja</a>
            <a href="<?= BASEURL ?>/halaman/gallery" class="hover:text-white transition-colors">Gallery</a>
            <a href="<?= BASEURL ?>/buku/ebook" class="hover:text-white transition-colors">E-Book</a>
            <a href="<?= BASEURL ?>/halaman/kontak" class="hover:text-white transition-colors">Contact</a>
        </div>
        
        <!-- Right Side Links -->
        <div class="flex items-center space-x-4">
            <div class="hidden sm:flex space-x-2 border-r border-gray-600 pr-4">
                <a href="#" class="text-white">Indonesia</a>
                <span class="text-gray-500">|</span>
                <a href="#" class="hover:text-white">English</a>
            </div>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?= BASEURL ?>/user/profil" class="hover:text-white font-semibold flex items-center gap-1">
                    <span class="material-symbols-outlined !text-[16px]">account_circle</span>
                    <?= isset($_SESSION['user_nama']) ? explode(' ', $_SESSION['user_nama'])[0] : 'Profil' ?>
                </a>
            <?php else: ?>
                <a href="<?= BASEURL ?>/user/login" class="hover:text-white">Log in</a>
                <a href="<?= BASEURL ?>/user/register" class="hover:text-white hidden sm:block">Create an account</a>
            <?php endif; ?>
            
            <!-- Dark Mode Toggle -->
            <button id="theme-toggle" class="ml-2 hover:text-white transition-colors focus:outline-none flex items-center justify-center">
                <span id="theme-toggle-dark-icon" class="hidden material-symbols-outlined !text-[18px]">light_mode</span>
                <span id="theme-toggle-light-icon" class="hidden material-symbols-outlined !text-[18px]">dark_mode</span>
            </button>
            
            <button class="hover:text-white pl-2">
                <span class="material-symbols-outlined !text-[18px]">search</span>
            </button>
            
            <?php 
                $cartCount = 0;
                if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                    require_once 'app/models/Buku_model.php';
                    $bmHeader = new Buku_model();
                    foreach ($_SESSION['cart'] as $id => $qty) {
                        $buku = $bmHeader->getBukuById($id);
                        if ($buku) { $cartCount += $qty; } 
                        else { unset($_SESSION['cart'][$id]); }
                    }
                }
            ?>
            <a href="<?= BASEURL ?>/keranjang" class="hover:text-white flex items-center bg-[#11233a] px-3 py-1 rounded">
                <span class="material-symbols-outlined !text-[18px] mr-1">shopping_cart</span>
                <span><?= $cartCount ?></span>
            </a>
        </div>
    </div>
</div>

<!-- Main Header (White) -->
<header class="bg-white shadow-sm sticky top-0 z-40 border-b border-gray-200">
    <div class="max-w-[1240px] mx-auto px-4 h-[84px] flex justify-between items-center">
        <!-- Logo -->
        <a href="<?= BASEURL ?>" class="flex items-center py-2 shrink-0 border-l-[3px] border-l-[#1a2f4c] pl-4">
            <img src="<?= BASEURL ?>/public/uploads/logo_press.png" class="h-12 w-auto object-contain" alt="Ma Chung Press Logo"/>
            <div class="ml-3 hidden sm:flex flex-col justify-center border-l border-gray-300 pl-3">
                <span class="text-[#0a264a] font-bold text-[13px] leading-tight tracking-wide">BADAN PENERBIT</span>
                <span class="text-[#0a264a] font-bold text-[13px] leading-tight tracking-wide">DAN PUBLIKASI</span>
            </div>
        </a>
        
        <!-- Categories Navigation -->
        <nav class="hidden lg:flex items-center gap-6">
            <a href="<?= BASEURL ?>/live" class="text-[13px] font-bold text-red-600 hover:text-red-700 tracking-wide uppercase transition-colors flex items-center gap-1 animate-pulse">
                <span class="w-2 h-2 bg-red-600 rounded-full"></span> LIVE
            </a>
            <a href="<?= BASEURL ?>/bundle" class="text-[13px] font-bold text-[#b30000] hover:text-[#1a2a3a] tracking-wide uppercase transition-colors">Paket Hemat</a>
            <a href="<?= BASEURL ?>/buku?category=Sosial%20%26%20Humaniora" class="text-[13px] font-bold text-[#1a2a3a] hover:text-[#b30000] tracking-wide uppercase transition-colors">Sosial & Humaniora</a>
            <a href="<?= BASEURL ?>/buku?category=Sains%20%26%20Teknologi" class="text-[13px] font-bold text-[#1a2a3a] hover:text-[#b30000] tracking-wide uppercase transition-colors">Sains & Teknologi</a>
            <a href="<?= BASEURL ?>/buku?category=Ekonomi%20%26%20Bisnis" class="text-[13px] font-bold text-[#1a2a3a] hover:text-[#b30000] tracking-wide uppercase transition-colors">Bisnis & Ekonomi</a>
            <a href="<?= BASEURL ?>/buku?category=Agro%20%26%20Fauna" class="text-[13px] font-bold text-[#1a2a3a] hover:text-[#b30000] tracking-wide uppercase transition-colors">Agro & Fauna</a>
        </nav>

        <!-- Mobile Menu Toggle -->
        <button onclick="document.getElementById('mobile-cat-menu').classList.toggle('hidden')" class="lg:hidden text-[#1a2a3a]">
            <span class="material-symbols-outlined text-3xl">menu</span>
        </button>
    </div>

    <!-- Mobile Navigation -->
    <div id="mobile-cat-menu" class="hidden lg:hidden border-t border-gray-200 bg-white">
        <div class="flex flex-col py-2 px-4 space-y-2">
            <a href="<?= BASEURL ?>/live" class="text-sm font-bold text-red-600 py-2 border-b border-gray-100 flex items-center gap-2">
                <span class="w-2 h-2 bg-red-600 rounded-full animate-pulse"></span> LIVE EVENTS
            </a>
            <a href="<?= BASEURL ?>/bundle" class="text-sm font-bold text-[#b30000] py-2 border-b border-gray-100">PAKET HEMAT</a>
            <a href="<?= BASEURL ?>/buku?category=Sosial%20%26%20Humaniora" class="text-sm font-bold text-[#1a2a3a] py-2 border-b border-gray-100">SOSIAL & HUMANIORA</a>
            <a href="<?= BASEURL ?>/buku?category=Sains%20%26%20Teknologi" class="text-sm font-bold text-[#1a2a3a] py-2 border-b border-gray-100">SAINS & TEKNOLOGI</a>
            <a href="<?= BASEURL ?>/buku?category=Ekonomi%20%26%20Bisnis" class="text-sm font-bold text-[#1a2a3a] py-2 border-b border-gray-100">BISNIS & EKONOMI</a>
            <a href="<?= BASEURL ?>/buku?category=Agro%20%26%20Fauna" class="text-sm font-bold text-[#1a2a3a] py-2 border-b border-gray-100">AGRO & FAUNA</a>
        </div>
    </div>
</header>

<!-- Floating WhatsApp Button -->
<a href="https://wa.me/6281234567890" target="_blank" class="float-wa" title="Hubungi Kami via WhatsApp">
    <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" fill="currentColor" viewBox="0 0 16 16">
        <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c-.003 1.396.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.004-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/>
    </svg>
</a>

<main class="flex-grow flex flex-col items-center w-full">
