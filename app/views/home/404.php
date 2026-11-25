<div class="min-h-[80vh] flex items-center justify-center py-20 px-4">
    <div class="max-w-2xl w-full text-center flex flex-col items-center">
        <!-- SVG Illustration -->
        <div class="mb-10 w-64 h-64 relative">
            <svg class="w-full h-full text-blue-100 dark:text-blue-900/30" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-1-13h2v6h-2zm0 8h2v2h-2z"/>
            </svg>
            <span class="material-symbols-outlined absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-[100px] text-blue-600 dark:text-blue-500 font-black" style="animation: float 3s ease-in-out infinite;">search_off</span>
        </div>
        
        <h1 class="text-6xl md:text-8xl font-black text-[#111318] dark:text-white mb-4 tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">404</h1>
        <h2 class="text-2xl md:text-3xl font-bold text-gray-800 dark:text-gray-200 mb-6">Oops! Halaman Tidak Ditemukan</h2>
        
        <p class="text-gray-500 dark:text-gray-400 mb-10 max-w-md mx-auto leading-relaxed text-lg">
            Buku atau halaman yang Anda cari mungkin telah dipindahkan, dihapus, atau Anda salah mengetikkan alamat URL.
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
            <a href="<?= BASEURL ?>" class="w-full sm:w-auto px-8 h-14 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold flex items-center justify-center gap-2 transition-all shadow-lg shadow-blue-500/30 hover:scale-105">
                <span class="material-symbols-outlined">home</span>
                Kembali ke Beranda
            </a>
            <a href="<?= BASEURL ?>/buku" class="w-full sm:w-auto px-8 h-14 bg-white dark:bg-gray-800 text-blue-600 dark:text-blue-400 border-2 border-blue-100 dark:border-blue-900/50 hover:bg-blue-50 dark:hover:bg-gray-700 rounded-xl font-bold flex items-center justify-center gap-2 transition-all hover:scale-105">
                <span class="material-symbols-outlined">auto_stories</span>
                Lihat Koleksi Buku
            </a>
        </div>
    </div>
</div>

<style>
    @keyframes float {
        0%, 100% { transform: translate(-50%, -50%); }
        50% { transform: translate(-50%, -60%); }
    }
</style>
