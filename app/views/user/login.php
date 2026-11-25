<div class="max-w-[1200px] mx-auto px-4 sm:px-10 py-10 w-full flex items-center justify-center">
    <div class="w-full max-w-6xl">
        <!-- Page Title Area -->
        <div class="text-center mb-10">
            <h1 class="text-[#111318] dark:text-white text-3xl md:text-4xl font-bold tracking-tight mb-3">Portal Layanan Ma Chung Press</h1>
            <p class="text-[#616f89] dark:text-gray-400 text-base md:text-lg max-w-2xl mx-auto">Masuk untuk mengakses layanan atau buat akun baru untuk mulai berbelanja buku dan memantau naskah Anda.</p>
        </div>

        <?php Flasher::flash(); ?>

        <!-- Authentication Card -->
        <div class="bg-white dark:bg-[#1a2230] rounded-2xl shadow-xl border border-[#e5e7eb] dark:border-gray-700 overflow-hidden flex flex-col md:flex-row relative">
            <!-- Divider for Desktop -->
            <div class="hidden md:block absolute top-10 bottom-10 left-1/2 w-[1px] bg-[#e5e7eb] dark:bg-gray-700 -translate-x-1/2"></div>
            <div class="hidden md:flex absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 size-10 rounded-full bg-white dark:bg-[#1a2230] border border-[#e5e7eb] dark:border-gray-700 items-center justify-center z-10">
                <span class="text-xs font-bold text-[#616f89] dark:text-gray-400">ATAU</span>
            </div>

            <!-- LEFT SIDE: Login -->
            <div class="flex-1 p-8 lg:p-12 flex flex-col justify-center">
                <div class="max-w-md mx-auto w-full">
                    <div class="mb-8">
                        <h2 class="text-[#111318] dark:text-white text-2xl font-bold mb-2">Masuk</h2>
                        <p class="text-[#616f89] dark:text-gray-400 text-sm">Selamat datang kembali! Silakan masukkan detail akun Anda.</p>
                    </div>
                    <form action="<?= BASEURL ?>/user/auth" method="POST" class="space-y-5">
                        <?= Csrf::getInputField() ?>
                        <!-- Email Input -->
                        <label class="flex flex-col">
                            <span class="text-[#111318] dark:text-gray-200 text-sm font-medium mb-2">Alamat Email</span>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="material-symbols-outlined text-[#616f89] text-[20px]">person</span>
                                </div>
                                <input required name="email" class="form-input w-full rounded-lg border border-[#dbdfe6] dark:border-gray-600 bg-white dark:bg-gray-800 text-[#111318] dark:text-white h-12 pl-10 pr-4 focus:ring-2 focus:ring-primary focus:border-transparent transition-all placeholder:text-[#9ca3af]" placeholder="email@contoh.com" type="email"/>
                            </div>
                        </label>
                        <!-- Password Input -->
                        <label class="flex flex-col">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-[#111318] dark:text-gray-200 text-sm font-medium">Password</span>
                                <a href="<?= BASEURL ?>/user/lupa_password" class="text-xs font-bold text-primary hover:text-blue-700 transition-colors">Lupa Password?</a>
                            </div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="material-symbols-outlined text-[#616f89] text-[20px]">lock</span>
                                </div>
                                <input required name="password" class="form-input w-full rounded-lg border border-[#dbdfe6] dark:border-gray-600 bg-white dark:bg-gray-800 text-[#111318] dark:text-white h-12 pl-10 pr-10 focus:ring-2 focus:ring-primary focus:border-transparent transition-all placeholder:text-[#9ca3af]" placeholder="••••••••" type="password"/>
                            </div>
                        </label>
                        <!-- Submit Button -->
                        <button class="w-full bg-primary hover:bg-primary-dark text-white font-bold h-12 rounded-lg shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 mt-2" type="submit">
                            <span>Masuk Sekarang</span>
                            <span class="material-symbols-outlined text-[20px]">login</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Mobile Divider -->
            <div class="md:hidden flex items-center gap-4 px-8 py-2">
                <div class="h-[1px] bg-[#e5e7eb] flex-1"></div>
                <span class="text-xs font-bold text-[#616f89]">ATAU</span>
                <div class="h-[1px] bg-[#e5e7eb] flex-1"></div>
            </div>

            <!-- RIGHT SIDE: Register -->
            <div class="flex-1 p-8 lg:p-12 flex flex-col justify-center bg-[#fcfcfd] dark:bg-[#151b26]">
                <div class="max-w-md mx-auto w-full">
                    <div class="mb-8">
                        <h2 class="text-[#111318] dark:text-white text-2xl font-bold mb-2">Daftar Akun Baru</h2>
                        <p class="text-[#616f89] dark:text-gray-400 text-sm">Bergabunglah untuk akses penuh ke pembelian buku dan pengajuan manuskrip.</p>
                    </div>
                    <form action="<?= BASEURL ?>/user/register" method="POST" class="space-y-5">
                        <?= Csrf::getInputField() ?>
                        <!-- Full Name -->
                        <label class="flex flex-col">
                            <span class="text-[#111318] dark:text-gray-200 text-sm font-medium mb-2">Nama Lengkap</span>
                            <input required name="nama" class="form-input w-full rounded-lg border border-[#dbdfe6] dark:border-gray-600 bg-white dark:bg-gray-800 text-[#111318] dark:text-white h-12 px-4 focus:ring-2 focus:ring-primary focus:border-transparent transition-all placeholder:text-[#9ca3af]" placeholder="Nama Anda" type="text"/>
                        </label>
                        <!-- Email Reg Input -->
                        <label class="flex flex-col">
                            <span class="text-[#111318] dark:text-gray-200 text-sm font-medium mb-2">Alamat Email</span>
                            <input required name="email" class="form-input w-full rounded-lg border border-[#dbdfe6] dark:border-gray-600 bg-white dark:bg-gray-800 text-[#111318] dark:text-white h-12 px-4 focus:ring-2 focus:ring-primary focus:border-transparent transition-all placeholder:text-[#9ca3af]" placeholder="email@contoh.com" type="email"/>
                        </label>
                        <!-- Password Reg Input -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <label class="flex flex-col">
                                <span class="text-[#111318] dark:text-gray-200 text-sm font-medium mb-2">Password</span>
                                <input required name="password" class="form-input w-full rounded-lg border border-[#dbdfe6] dark:border-gray-600 bg-white dark:bg-gray-800 text-[#111318] dark:text-white h-12 px-4 focus:ring-2 focus:ring-primary focus:border-transparent transition-all placeholder:text-[#9ca3af]" placeholder="••••••••" type="password"/>
                            </label>
                            <label class="flex flex-col">
                                <span class="text-[#111318] dark:text-gray-200 text-sm font-medium mb-2">Konfirmasi</span>
                                <input required name="confirm" class="form-input w-full rounded-lg border border-[#dbdfe6] dark:border-gray-600 bg-white dark:bg-gray-800 text-[#111318] dark:text-white h-12 px-4 focus:ring-2 focus:ring-primary focus:border-transparent transition-all placeholder:text-[#9ca3af]" placeholder="••••••••" type="password"/>
                            </label>
                        </div>
                        <!-- Register Button -->
                        <button class="w-full bg-white dark:bg-gray-700 border border-[#dbdfe6] dark:border-gray-600 hover:bg-[#f3f4f6] dark:hover:bg-gray-600 text-[#111318] dark:text-white font-bold h-12 rounded-lg transition-all flex items-center justify-center gap-2 mt-2 group" type="submit">
                            <span>Buat Akun</span>
                            <span class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
