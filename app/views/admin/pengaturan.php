<div class="flex justify-between items-center mb-6">
    <h3 class="font-bold text-xl text-gray-800">Pengaturan Sistem (General Settings)</h3>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
    <form action="<?= BASEURL ?>/admin/update_pengaturan" method="POST" class="p-6 md:p-8">
                        <?= Csrf::getInputField() ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- Kolom Kiri: Informasi Umum & Kontak -->
            <div class="space-y-6">
                <div>
                    <h4 class="text-base font-semibold text-gray-800 border-b pb-2 mb-4">Informasi Umum</h4>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Website (Site Title)</label>
                            <input type="text" name="site_title" value="<?= htmlspecialchars($data['settings']['site_title'] ?? '') ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Teks Tentang Kami (Footer)</label>
                            <textarea name="about_text" rows="4" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"><?= htmlspecialchars($data['settings']['about_text'] ?? '') ?></textarea>
                            <p class="text-xs text-gray-500 mt-1">Teks singkat yang muncul di bagian bawah halaman web (footer).</p>
                        </div>
                    </div>
                </div>

                <div>
                    <h4 class="text-base font-semibold text-gray-800 border-b pb-2 mb-4 mt-8">Sosial Media</h4>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">URL Facebook</label>
                            <input type="url" name="facebook_url" value="<?= htmlspecialchars($data['settings']['facebook_url'] ?? '') ?>" placeholder="https://facebook.com/..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">URL Instagram</label>
                            <input type="url" name="instagram_url" value="<?= htmlspecialchars($data['settings']['instagram_url'] ?? '') ?>" placeholder="https://instagram.com/..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Detail Kontak & Alamat -->
            <div class="space-y-6">
                <div>
                    <h4 class="text-base font-semibold text-gray-800 border-b pb-2 mb-4">Kontak & Alamat</h4>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email Publik</label>
                            <input type="email" name="contact_email" value="<?= htmlspecialchars($data['settings']['contact_email'] ?? '') ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            <p class="text-xs text-gray-500 mt-1">Email yang akan dihubungi oleh pengunjung/penulis.</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon / WhatsApp</label>
                            <input type="text" name="contact_phone" value="<?= htmlspecialchars($data['settings']['contact_phone'] ?? '') ?>" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                            <textarea name="address" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"><?= htmlspecialchars($data['settings']['address'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
                
                <!-- Spacer for aesthetic -->
                <div class="pt-8">
                    <div class="bg-blue-50 p-4 rounded-lg border border-blue-100 flex gap-3">
                        <span class="material-symbols-outlined text-blue-600 mt-0.5">info</span>
                        <div>
                            <h5 class="text-sm font-semibold text-blue-800">Catatan Perubahan</h5>
                            <p class="text-xs text-blue-700 mt-1">
                                Perubahan pada halaman pengaturan ini akan langsung diterapkan secara *real-time* ke seluruh pengunjung publik yang membuka halaman utama web Ma Chung Press.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        
        <div class="mt-10 flex justify-end gap-3 pt-6 border-t border-gray-100">
            <button type="submit" class="px-6 py-2.5 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700 shadow-sm flex items-center gap-2">
                <span class="material-symbols-outlined !text-[18px]">save</span> Simpan Pengaturan
            </button>
        </div>
    </form>
</div>
