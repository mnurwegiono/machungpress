<?php
require_once __DIR__ . '/../../models/Setting_model.php';
$settingModelFooter = new Setting_model();
$footerSettings = $settingModelFooter->getAllSettings();
?>
</main>

<!-- Footer -->
<footer class="w-full mt-auto font-sans">
    <div class="bg-[#114164] pt-12 pb-16">
        <div class="max-w-[1240px] mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-10">
            
            <!-- Column 1: Brand & Contact -->
            <div class="col-span-1">
                <div class="flex items-center mb-6">
                    <img src="<?= BASEURL ?>/public/uploads/logo_press.png" class="h-10 w-auto object-contain brightness-0 invert opacity-90" alt="Ma Chung Press Logo"/>
                    <div class="ml-3 flex flex-col justify-center border-l border-white/30 pl-3">
                        <span class="text-white font-bold text-[13px] leading-tight tracking-wide">BADAN PENERBIT</span>
                        <span class="text-white font-bold text-[13px] leading-tight tracking-wide">DAN PUBLIKASI</span>
                    </div>
                </div>
                
                <h4 class="text-white font-semibold text-sm mb-2">Penerbit dan Percetakan</h4>
                <div class="text-[#a3c2d1] text-[13px] leading-[1.8] flex flex-col gap-1">
                    <p><?= htmlspecialchars($footerSettings['about_text'] ?? 'Ma Chung Press') ?></p>
                    <p class="mt-2 text-white font-semibold">Kontak Kami:</p>
                    <p><?= htmlspecialchars($footerSettings['address'] ?? 'Villa Puncak Tidar N-01, Malang, Jawa Timur 65151') ?></p>
                    <p>Telepon/WA: <?= htmlspecialchars($footerSettings['contact_phone'] ?? '(0341) 550 171') ?></p>
                    <p>Email: <?= htmlspecialchars($footerSettings['contact_email'] ?? 'press@machung.ac.id') ?></p>
                </div>
            </div>

            <!-- Column 2: Information -->
            <div class="col-span-1 md:pl-10">
                <h4 class="text-[#f4b41a] font-bold text-[15px] mb-6">Information</h4>
                <ul class="flex flex-col gap-2.5 text-[#a3c2d1] text-[13px]">
                    <li><a href="<?= BASEURL ?>/halaman/syarat" class="hover:text-white transition-colors">Syarat & Ketentuan</a></li>
                    <li><a href="<?= BASEURL ?>/halaman/faq" class="hover:text-white transition-colors">Cara Belanja</a></li>
                    <li><a href="<?= BASEURL ?>/halaman/pengiriman" class="hover:text-white transition-colors">Pengiriman</a></li>
                    <li><a href="<?= BASEURL ?>/halaman/pembayaran" class="hover:text-white transition-colors">Pembayaran</a></li>
                    <li><a href="<?= BASEURL ?>/halaman/kontak" class="hover:text-white transition-colors">Hubungi Kami</a></li>
                </ul>
            </div>

            <!-- Column 3: User Control -->
            <div class="col-span-1">
                <h4 class="text-[#f4b41a] font-bold text-[15px] mb-6">User Control</h4>
                <ul class="flex flex-col gap-2.5 text-[#a3c2d1] text-[13px]">
                    <li><a href="<?= BASEURL ?>/user/login" class="hover:text-white transition-colors">Member Login</a></li>
                    <li><a href="<?= BASEURL ?>/user/register" class="hover:text-white transition-colors">Member Register</a></li>
                    <li><a href="<?= BASEURL ?>/user/forgot" class="hover:text-white transition-colors">Forgot Password</a></li>
                    <li><a href="<?= BASEURL ?>/halaman/lacak" class="hover:text-white transition-colors">Order Tracking</a></li>
                </ul>
            </div>

        </div>
    </div>
    
    <!-- Bottom Bar -->
    <div class="bg-[#152737] py-4">
        <div class="max-w-[1240px] mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-[#8e9ca8] text-[12px]">© <?= date('Y') ?> <?= htmlspecialchars($footerSettings['site_title'] ?? 'MA CHUNG PRESS') ?>. All Rights Reserved.</p>
            <div class="flex items-center gap-4">
                <div class="flex gap-2">
                    <?php if (!empty($footerSettings['facebook_url']) && $footerSettings['facebook_url'] !== '#'): ?>
                    <a href="<?= htmlspecialchars($footerSettings['facebook_url']) ?>" target="_blank" class="text-[#8e9ca8] hover:text-white transition-colors">
                        Facebook
                    </a>
                    <?php endif; ?>
                    <?php if (!empty($footerSettings['instagram_url']) && $footerSettings['instagram_url'] !== '#'): ?>
                    <a href="<?= htmlspecialchars($footerSettings['instagram_url']) ?>" target="_blank" class="text-[#8e9ca8] hover:text-white transition-colors">
                        Instagram
                    </a>
                    <?php endif; ?>
                </div>
                <div class="flex gap-2 bg-white/10 p-1 rounded">
                    <!-- Simulated payment icons -->
                    <div class="h-5 w-8 bg-white rounded text-[8px] font-bold text-blue-800 flex items-center justify-center">BCA</div>
                    <div class="h-5 w-8 bg-white rounded text-[8px] font-bold text-orange-600 flex items-center justify-center">BNI</div>
                    <div class="h-5 w-8 bg-white rounded text-[8px] font-bold text-blue-600 flex items-center justify-center">BRI</div>
                    <div class="h-5 w-8 bg-white rounded text-[8px] font-bold text-yellow-600 flex items-center justify-center">Mandiri</div>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Initialize simple scripts if needed globally -->
<script>
    // Theme Toggle Logic
    const themeToggleBtn = document.getElementById('theme-toggle');
    const darkIcon = document.getElementById('theme-toggle-dark-icon');
    const lightIcon = document.getElementById('theme-toggle-light-icon');

    // Change the icons inside the button based on previous settings
    if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        lightIcon.classList.remove('hidden');
    } else {
        darkIcon.classList.remove('hidden');
    }

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', function() {
            // toggle icons
            darkIcon.classList.toggle('hidden');
            lightIcon.classList.toggle('hidden');

            // if set via local storage previously
            if (localStorage.getItem('theme')) {
                if (localStorage.getItem('theme') === 'light') {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('theme', 'light');
                }

            // if NOT set via local storage previously
            } else {
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                }
            }
        });
    }
</script>
</body>
</html>
