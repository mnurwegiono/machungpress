<!-- Hero / Cover Section -->
<section class="w-full relative h-[360px] bg-cover bg-center flex items-center justify-center text-white" style='background-image: linear-gradient(rgba(17, 82, 212, 0.85), rgba(16, 22, 34, 0.9)), url("https://lh3.googleusercontent.com/aida-public/AB6AXuCNfrRunPl-cfaMNKcDKFIV6lH9YDs7RM8yca0JweC4IwsRQvBZxWRQWUUB9k9RWjomcTXxUQMfOjCFN2Q7lgEJF1s2Id0BfMVJX_TQe9DzjnaRqcBKIG50TVn0I8AWwYoXrQ-uttsfsZ3v09AkRHzgZc7KDA0kj3dmF5_FJQRHAT9_2XhhJqCN44kzbdfnotQ35UZXAiL4Dku7WY3SACUp6r2WIjKpr2T8n-Chm7bn5FJ0tsXZt4YpQUn9_1P7dI0pw4NJGPrQxWRz");'>
    <div class="max-w-[800px] text-center px-4">
        <h1 class="text-4xl sm:text-5xl font-black mb-4 tracking-tight">Tentang Ma Chung Press</h1>
        <p class="text-blue-100 text-base sm:text-lg max-w-2xl mx-auto leading-relaxed">
            Unit penerbitan akademik Universitas Ma Chung yang berkomitmen menyebarluaskan pengetahuan, inovasi, dan literatur berkualitas.
        </p>
        <div class="mt-6 flex flex-wrap justify-center gap-4">
            <a href="<?= BASEURL ?>/buku" class="h-12 px-6 rounded-lg bg-white text-primary hover:bg-gray-100 font-bold flex items-center justify-center transition-transform hover:scale-105">
                Lihat Katalog
            </a>
            <a href="<?= BASEURL ?>/halaman/kontak" class="h-12 px-6 rounded-lg bg-transparent border border-white text-white hover:bg-white/10 font-bold flex items-center justify-center transition-transform hover:scale-105">
                Hubungi Kami
            </a>
        </div>
    </div>
</section>

<!-- History Section (Split Layout) -->
<section class="py-16 w-full bg-white dark:bg-background-dark">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-10">
        <div class="flex flex-col lg:flex-row gap-12 items-center">
            <div class="w-full lg:w-1/2">
                <div class="relative rounded-2xl overflow-hidden shadow-2xl aspect-[4/3] group">
                    <div class="absolute inset-0 bg-primary/10 group-hover:bg-transparent transition-colors duration-500 z-10"></div>
                    <img alt="Old books stacked on a wooden table in a library" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBtXycMHi7lK6va-ljpmKro0HvgQ4krZJW2NEeXoIcqvglWzIsjoRAohsxnz8_fwP9RIJI73mLJ5cZnoNli0bUUSK4rP6pwRzp0bLhXK1MG0LSjA8NpL5Bt13yknpC5I1oXHhRO17dIbATt31u8WmzTz5J0bqVPkGdoZtmOAln1HslQfueL6SJ9LRd8n_tQA9JVwmV1bAFNn5-fDfLi5m2S_0tnboM8VAo8YLvrpphbLcXsMvoBkdn1k2QUlnJdgvb8KSEE8z3yBKU0"/>
                </div>
            </div>
            <div class="w-full lg:w-1/2 flex flex-col gap-6">
                <div class="flex flex-col gap-2">
                    <div class="flex items-center gap-2 text-primary font-bold uppercase tracking-wider text-sm">
                        <span class="w-8 h-[2px] bg-primary"></span>
                        <span>Sejarah Singkat</span>
                    </div>
                    <h2 class="text-[#111318] dark:text-white text-3xl sm:text-4xl font-bold leading-tight">
                        Dedikasi Sejak 2010
                    </h2>
                </div>
                <div class="prose prose-lg text-[#616f89] dark:text-gray-300">
                    <p>
                        Berdiri sejak tahun 2010, Ma Chung Press berdedikasi untuk menerbitkan karya ilmiah dan buku teks berkualitas yang mendukung visi Universitas Ma Chung. 
                    </p>
                    <p class="mt-4">
                        Kami memulai langkah kecil dengan menerbitkan jurnal internal dan prosiding konferensi. Kini, kami telah berkembang menjadi penerbit universitas yang diakui secara nasional, dengan ratusan judul buku yang mencakup berbagai disiplin ilmu, mulai dari ekonomi, teknologi, hingga humaniora.
                    </p>
                    <p class="mt-4">
                        Komitmen kami adalah menjadi jembatan antara akademisi dan masyarakat luas, memastikan bahwa ilmu pengetahuan dapat diakses dan bermanfaat bagi kemajuan bangsa.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vision & Mission -->
<section class="py-20 w-full bg-background-light dark:bg-[#151b2b]">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-10">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <h2 class="text-[#111318] dark:text-white text-3xl font-bold mb-4">Visi & Misi</h2>
            <p class="text-[#616f89] dark:text-gray-400">Landasan kami dalam berkarya dan berkontribusi untuk dunia pendidikan Indonesia.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Vision Card -->
            <div class="bg-white dark:bg-[#1e2736] p-8 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md transition-shadow relative overflow-hidden">
                <div class="absolute top-0 right-0 p-8 opacity-5 text-primary">
                    <span class="material-symbols-outlined text-[120px]">visibility</span>
                </div>
                <div class="relative z-10 flex flex-col h-full">
                    <div class="size-12 rounded-lg bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center mb-6">
                        <span class="material-symbols-outlined text-primary text-[28px]">visibility</span>
                    </div>
                    <h3 class="text-xl font-bold text-[#111318] dark:text-white mb-4">Visi Kami</h3>
                    <p class="text-[#616f89] dark:text-gray-300 leading-relaxed text-lg">
                        "Menjadi penerbit universitas terkemuka yang mengedepapan kualitas akademik, inovasi, dan kontribusi nyata bagi pengembangan ilmu pengetahuan di Indonesia."
                    </p>
                </div>
            </div>
            <!-- Mission Card -->
            <div class="bg-white dark:bg-[#1e2736] p-8 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md transition-shadow relative overflow-hidden">
                <div class="absolute top-0 right-0 p-8 opacity-5 text-primary">
                    <span class="material-symbols-outlined text-[120px]">rocket_launch</span>
                </div>
                <div class="relative z-10 flex flex-col h-full">
                    <div class="size-12 rounded-lg bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center mb-6">
                        <span class="material-symbols-outlined text-primary text-[28px]">rocket_launch</span>
                    </div>
                    <h3 class="text-xl font-bold text-[#111318] dark:text-white mb-4">Misi Kami</h3>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-primary mt-1 text-[20px]">check_circle</span>
                            <span class="text-[#616f89] dark:text-gray-300">Menerbitkan karya ilmiah yang orisinal, mutakhir, dan berkualitas tinggi.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-primary mt-1 text-[20px]">check_circle</span>
                            <span class="text-[#616f89] dark:text-gray-300">Mendukung literasi akademik di lingkungan kampus dan masyarakat luas.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-primary mt-1 text-[20px]">check_circle</span>
                            <span class="text-[#616f89] dark:text-gray-300">Menyediakan platform penerbitan yang profesional bagi para akademisi.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Editorial Team Section -->
<section class="py-20 w-full bg-white dark:bg-background-dark">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-10">
        <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
            <div class="max-w-2xl">
                <h2 class="text-[#111318] dark:text-white text-3xl font-bold mb-4">Tim Editorial</h2>
                <p class="text-[#616f89] dark:text-gray-400">
                    Di balik setiap buku berkualitas, terdapat tim yang berdedikasi untuk menjaga standar akademik dan integritas editorial.
                </p>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Team Member 1 -->
            <div class="group flex flex-col items-center p-6 rounded-xl bg-background-light dark:bg-[#1e2736] border border-transparent hover:border-primary/20 transition-all">
                <div class="w-32 h-32 rounded-full overflow-hidden mb-4 border-4 border-white dark:border-gray-700 shadow-lg">
                    <img alt="Portrait of Dr. Hendra Gunawan" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAOVtUkRsBR8CofJhF6mlFPbvBPg5YsuZPhRfd0jIJYG1U2PXE7eV5EzSwoLZVhBlK2Z3YEJRiFiMP0l5P7SJ6SaU6mj_OoQ-00agjxoUJcjYh-wVM9gnhqClMjb2Z_UGS4ThJ-3GpuHVXbrfrQc8YKF0_z4Ywqs4UkpM5b12xiFQK0-hAEJpHtmPvzWPEqWB8Q6DL4DySni8vkvvB15teW3eFMgUA-ACNmjgYGOX0hUFWVJBeHmSSMJI2pqeAH8NrbLuDEmtMNiHjX"/>
                </div>
                <h3 class="text-lg font-bold text-[#111318] dark:text-white text-center">Dr. Hendra Gunawan</h3>
                <p class="text-primary text-sm font-medium mb-2">Editor-in-Chief</p>
                <p class="text-[#616f89] dark:text-gray-400 text-xs text-center">Universitas Ma Chung</p>
            </div>
            <!-- Team Member 2 -->
            <div class="group flex flex-col items-center p-6 rounded-xl bg-background-light dark:bg-[#1e2736] border border-transparent hover:border-primary/20 transition-all">
                <div class="w-32 h-32 rounded-full overflow-hidden mb-4 border-4 border-white dark:border-gray-700 shadow-lg">
                    <img alt="Portrait of Sarah Wijaya, M.Hum" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC1Zd6rMM63xc82FCwD0e_r94y5hgXZvc2_bFnF-I8vZJz0U5eXzo6MAdNJXGB70sID7QzrAIjgLqkaJ1ySmdAJ0ffgCWS75IWn_QwJTnC-FfPL6sy-IP0ZpPc9eN5UZB9uBfvh8q4FuPaZE9_DjKf9HTrG5QKMIA8PDfTF0MQMO3vSrhE8Yvdq7EFEjL0Crka2Sgw5uFQZJDNbNNGyqH7vZUlQl7Pv0ddlm1SPh3i0Ch96tN-sIChoX7GyGyBla3wYGUASOCD0JDKw"/>
                </div>
                <h3 class="text-lg font-bold text-[#111318] dark:text-white text-center">Sarah Wijaya, M.Hum</h3>
                <p class="text-primary text-sm font-medium mb-2">Managing Editor</p>
                <p class="text-[#616f89] dark:text-gray-400 text-xs text-center">Fakultas Bahasa & Seni</p>
            </div>
            <!-- Team Member 3 -->
            <div class="group flex flex-col items-center p-6 rounded-xl bg-background-light dark:bg-[#1e2736] border border-transparent hover:border-primary/20 transition-all">
                <div class="w-32 h-32 rounded-full overflow-hidden mb-4 border-4 border-white dark:border-gray-700 shadow-lg">
                    <img alt="Portrait of Prof. Budi Santoso" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCvCqobqutZrcQKG6TJZq2V2DVM3ExcB9YIsVdolKRz0IrgQmdlBU-9s9knReQUz_F2cZ-MsEFkGFXx7CF-iSLrt7uaDzdEYhMkUFrprboNBg7Tk6z--gSAqh_9RcbanyKsOpT5-hk9r4ghZcazESTQrm1UHX5OQOY2qrERZtma4Jrc-8VL77dg-QBS5o-s8Ox4j9erBmIcwGj31aVuxxE_DKGOtV2gp5idCfH4ZexYrFiviqiBpWBSoIObn4QInyUhPZFLhsQc9zq9"/>
                </div>
                <h3 class="text-lg font-bold text-[#111318] dark:text-white text-center">Prof. Budi Santoso</h3>
                <p class="text-primary text-sm font-medium mb-2">Dewan Penasehat</p>
                <p class="text-[#616f89] dark:text-gray-400 text-xs text-center">Universitas Indonesia</p>
            </div>
            <!-- Team Member 4 -->
            <div class="group flex flex-col items-center p-6 rounded-xl bg-background-light dark:bg-[#1e2736] border border-transparent hover:border-primary/20 transition-all">
                <div class="w-32 h-32 rounded-full overflow-hidden mb-4 border-4 border-white dark:border-gray-700 shadow-lg">
                    <img alt="Portrait of Lina Kusuma, S.Ds" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC-6nMnyov4EGP4X8KxG1IOFHH2sFjIZnyNsOYaIPHhyIfdIXsbdQcMnMcj0Uraan__KobcRR1FmI-oYHbEKwL93UuPwvDkksVktGBtJh8SOHi4FbZnBANvQjkM8mk_5Q5OYZKsqejURGUIwi3jCAm9d-JlMpZgnnOe_K3bV3ueBIoLfWVZLedwQW6X2Ofy6brZj9X-imMXiEwiZ87OzkQE7ajOvQTJ5Ocmf6j2Ly3k4Z6kAaVrxB5MapITegFAAxSJDbejTwZf8QPU"/>
                </div>
                <h3 class="text-lg font-bold text-[#111318] dark:text-white text-center">Lina Kusuma, S.Ds</h3>
                <p class="text-primary text-sm font-medium mb-2">Desainer Layout</p>
                <p class="text-[#616f89] dark:text-gray-400 text-xs text-center">Universitas Ma Chung</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-16 w-full bg-background-light dark:bg-[#151b2b]">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-10">
        <div class="bg-primary rounded-2xl p-8 sm:p-12 text-center text-white relative overflow-hidden" style='background-image: linear-gradient(rgba(17, 82, 212, 0.9), rgba(16, 22, 34, 0.9)), url("https://lh3.googleusercontent.com/aida-public/AB6AXuCNfrRunPl-cfaMNKcDKFIV6lH9YDs7RM8yca0JweC4IwsRQvBZxWRQWUUB9k9RWjomcTXxUQMfOjCFN2Q7lgEJF1s2Id0BfMVJX_TQe9DzjnaRqcBKIG50TVn0I8AWwYoXrQ-uttsfsZ3v09AkRHzgZc7KDA0kj3dmF5_FJQRHAT9_2XhhJqCN44kzbdfnotQ35UZXAiL4Dku7WY3SACUp6r2WIjKpr2T8n-Chm7bn5FJ0tsXZt4YpQUn9_1P7dI0pw4NJGPrQxWRz"); background-size: cover; background-position: center;'>
            <div class="relative z-10 max-w-2xl mx-auto">
                <h2 class="text-3xl sm:text-4xl font-black mb-4 tracking-tight">Ingin Menerbitkan Buku?</h2>
                <p class="text-blue-100 text-lg mb-8 font-normal">
                    Kami mengundang para akademisi dan peneliti untuk menerbitkan karya tulis ilmiah bersama Ma Chung Press.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="<?= BASEURL ?>/manuskrip" class="bg-white text-primary hover:bg-gray-100 h-12 px-8 rounded-lg font-bold flex items-center justify-center transition-all shadow-lg">
                        Mulai Pengajuan Naskah
                    </a>
                    <a href="<?= BASEURL ?>/halaman/kontak" class="bg-transparent border border-white text-white hover:bg-white/10 h-12 px-8 rounded-lg font-bold flex items-center justify-center transition-all">
                        Hubungi Redaksi
                    </a>
                </div>
            </div>
            <!-- Decorative shapes -->
            <div class="absolute -right-10 -bottom-10 w-40 h-40 rounded-full bg-white/5 blur-xl"></div>
            <div class="absolute -left-10 -top-10 w-40 h-40 rounded-full bg-blue-400/10 blur-xl"></div>
        </div>
    </div>
</section>
