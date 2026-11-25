<div class="min-h-screen flex items-center justify-center bg-gray-50 dark:bg-[#111318] py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full bg-white dark:bg-[#1a2130] p-8 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-800">
        
        <div class="text-center mb-8">
            <a href="<?= BASEURL ?>" class="inline-block mb-6">
                <div class="w-16 h-16 bg-blue-600 rounded-xl flex items-center justify-center mx-auto shadow-lg shadow-blue-600/30">
                    <span class="material-symbols-outlined text-white text-3xl">menu_book</span>
                </div>
            </a>
            <h2 class="text-3xl font-black text-gray-900 dark:text-white mb-2">Lupa Kata Sandi?</h2>
            <p class="text-gray-500 dark:text-gray-400">Masukkan email Anda untuk menerima tautan reset kata sandi.</p>
        </div>

        <?php Flasher::flash(); ?>

        <form class="space-y-6" action="<?= BASEURL ?>/user/lupa_password" method="POST">
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Alamat Email</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="material-symbols-outlined text-gray-400 text-[20px]">mail</span>
                    </div>
                    <input id="email" name="email" type="email" required class="form-input block w-full pl-11 pr-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all placeholder-gray-400" placeholder="nama@email.com">
                </div>
            </div>

            <button type="submit" class="w-full flex justify-center items-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                Kirim Tautan Reset
            </button>
        </form>

        <div class="mt-8 text-center">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Ingat kata sandi Anda? 
                <a href="<?= BASEURL ?>/user/login" class="font-bold text-blue-600 hover:text-blue-500 transition-colors">Masuk kembali</a>
            </p>
        </div>
    </div>
</div>
