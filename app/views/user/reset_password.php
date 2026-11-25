<div class="min-h-screen flex items-center justify-center bg-gray-50 dark:bg-[#111318] py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full bg-white dark:bg-[#1a2130] p-8 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-800">
        
        <div class="text-center mb-8">
            <a href="<?= BASEURL ?>" class="inline-block mb-6">
                <div class="w-16 h-16 bg-blue-600 rounded-xl flex items-center justify-center mx-auto shadow-lg shadow-blue-600/30">
                    <span class="material-symbols-outlined text-white text-3xl">key</span>
                </div>
            </a>
            <h2 class="text-3xl font-black text-gray-900 dark:text-white mb-2">Reset Kata Sandi</h2>
            <p class="text-gray-500 dark:text-gray-400">Masukkan kata sandi baru Anda di bawah ini.</p>
        </div>

        <?php Flasher::flash(); ?>

        <form class="space-y-5" action="<?= BASEURL ?>/user/reset_password/<?= $data['token'] ?>" method="POST">
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Kata Sandi Baru</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="material-symbols-outlined text-gray-400 text-[20px]">lock</span>
                    </div>
                    <input id="password" name="password" type="password" required class="form-input block w-full pl-11 pr-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all placeholder-gray-400" placeholder="Minimal 8 karakter">
                </div>
            </div>

            <div>
                <label for="confirm" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Konfirmasi Kata Sandi Baru</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="material-symbols-outlined text-gray-400 text-[20px]">lock_reset</span>
                    </div>
                    <input id="confirm" name="confirm" type="password" required class="form-input block w-full pl-11 pr-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all placeholder-gray-400" placeholder="Ulangi kata sandi baru">
                </div>
            </div>

            <button type="submit" class="w-full flex justify-center items-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors mt-2">
                Simpan Kata Sandi Baru
            </button>
        </form>
    </div>
</div>
