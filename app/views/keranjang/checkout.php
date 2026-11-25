<div class="max-w-[1200px] mx-auto px-4 md:px-10 py-6 md:py-10 w-full flex-grow">
    <!-- Breadcrumbs -->
    <nav class="flex mb-6 text-sm text-slate-500 dark:text-slate-400">
        <a class="hover:text-primary transition-colors" href="<?= BASEURL ?>">Beranda</a>
        <span class="mx-2">/</span>
        <a class="hover:text-primary transition-colors" href="<?= BASEURL ?>/keranjang">Keranjang</a>
        <span class="mx-2">/</span>
        <span class="text-slate-900 dark:text-slate-200 font-medium">Pembayaran</span>
    </nav>

    <!-- Page Heading -->
    <div class="mb-8">
        <h1 class="text-3xl font-black tracking-tight text-slate-900 dark:text-white mb-2">Proses Pembayaran</h1>
        <p class="text-slate-500 dark:text-slate-400">Harap lengkapi alamat pengiriman dan pilih metode pembayaran Anda.</p>
    </div>

    <?php if (isset($_SESSION['flash'])): ?>
        <div class="mb-6 p-4 rounded-xl font-bold flex items-center gap-2 <?= $_SESSION['flash']['type'] === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
            <span class="material-symbols-outlined"><?= $_SESSION['flash']['type'] === 'success' ? 'check_circle' : 'error' ?></span>
            <span><?= $_SESSION['flash']['message'] ?></span>
            <?php unset($_SESSION['flash']); ?>
        </div>
    <?php endif; ?>

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Checkout Details Form -->
        <div class="flex-1 flex flex-col gap-6">
            <form id="checkoutForm" action="<?= BASEURL ?>/keranjang/checkout" method="POST" class="flex flex-col gap-6">
                        <?= Csrf::getInputField() ?>
                <!-- Delivery Info Card -->
                <div class="bg-white dark:bg-[#1a202c] rounded-xl border border-slate-200 dark:border-gray-700 p-6 shadow-sm">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">local_shipping</span>
                        Alamat Pengiriman
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1 sm:col-span-2">
                            <label class="text-sm font-semibold text-slate-700 dark:text-gray-300">Nama Penerima</label>
                            <input required name="nama_penerima" value="<?= htmlspecialchars($data['user']['nama'] ?? '') ?>" class="form-input w-full rounded-lg border-slate-200 dark:border-gray-700 bg-slate-50 dark:bg-gray-800 text-[#111318] dark:text-white p-3 text-sm focus:border-primary focus:ring-primary" type="text" placeholder="Nama Lengkap"/>
                        </div>
                        <div class="flex flex-col gap-1 sm:col-span-2">
                            <label class="text-sm font-semibold text-slate-700 dark:text-gray-300">Nomor Telepon</label>
                            <input required name="telepon_penerima" value="<?= htmlspecialchars($data['user']['telepon'] ?? '') ?>" class="form-input w-full rounded-lg border-slate-200 dark:border-gray-700 bg-slate-50 dark:bg-gray-800 text-[#111318] dark:text-white p-3 text-sm focus:border-primary focus:ring-primary" type="text" placeholder="Contoh: 08123456789"/>
                        </div>
                        <div class="flex flex-col gap-1 sm:col-span-2">
                            <label class="text-sm font-semibold text-slate-700 dark:text-gray-300">Alamat Lengkap</label>
                            <textarea required name="alamat_penerima" rows="3" class="form-textarea w-full rounded-lg border-slate-200 dark:border-gray-700 bg-slate-50 dark:bg-gray-800 text-[#111318] dark:text-white p-3 text-sm focus:border-primary focus:ring-primary" placeholder="Nama jalan, Nomor rumah, RT/RW, Kelurahan, Kecamatan"><?= htmlspecialchars($data['user']['alamat'] ?? '') ?></textarea>
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="text-sm font-semibold text-slate-700 dark:text-gray-300">Provinsi</label>
                            <select id="provinsi" required name="provinsi" class="form-select w-full rounded-lg border-slate-200 dark:border-gray-700 bg-slate-50 dark:bg-gray-800 text-[#111318] dark:text-white p-3 text-sm focus:border-primary focus:ring-primary">
                                <option value="">Pilih Provinsi</option>
                            </select>
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="text-sm font-semibold text-slate-700 dark:text-gray-300">Kota / Kabupaten</label>
                            <select id="kota" required name="kota" class="form-select w-full rounded-lg border-slate-200 dark:border-gray-700 bg-slate-50 dark:bg-gray-800 text-[#111318] dark:text-white p-3 text-sm focus:border-primary focus:ring-primary" disabled>
                                <option value="">Pilih Kota</option>
                            </select>
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="text-sm font-semibold text-slate-700 dark:text-gray-300">Kode Pos</label>
                            <input required name="kode_pos" class="form-input w-full rounded-lg border-slate-200 dark:border-gray-700 bg-slate-50 dark:bg-gray-800 text-[#111318] dark:text-white p-3 text-sm focus:border-primary focus:ring-primary" type="text" placeholder="Contoh: 65151"/>
                        </div>
                    </div>
                </div>

                <!-- Shipping Methods Card -->
                <div class="bg-white dark:bg-[#1a202c] rounded-xl border border-slate-200 dark:border-gray-700 p-6 shadow-sm">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">local_shipping</span>
                        Kurir Pengiriman
                    </h3>
                    <div class="grid grid-cols-3 gap-3 mb-4">
                        <label class="flex flex-col items-center justify-center gap-2 p-3 rounded-xl border border-slate-200 dark:border-gray-700 cursor-pointer hover:border-primary transition-all kurir-btn">
                            <input type="radio" name="courier" value="jne" class="hidden">
                            <span class="font-bold text-sm">JNE</span>
                        </label>
                        <label class="flex flex-col items-center justify-center gap-2 p-3 rounded-xl border border-slate-200 dark:border-gray-700 cursor-pointer hover:border-primary transition-all kurir-btn">
                            <input type="radio" name="courier" value="pos" class="hidden">
                            <span class="font-bold text-sm">POS</span>
                        </label>
                        <label class="flex flex-col items-center justify-center gap-2 p-3 rounded-xl border border-slate-200 dark:border-gray-700 cursor-pointer hover:border-primary transition-all kurir-btn">
                            <input type="radio" name="courier" value="tiki" class="hidden">
                            <span class="font-bold text-sm">TIKI</span>
                        </label>
                    </div>
                    <div id="shipping_options" class="flex flex-col gap-3">
                        <p class="text-gray-500 text-sm text-center py-4">Silakan pilih Provinsi, Kota, dan Kurir terlebih dahulu.</p>
                    </div>
                    <!-- Hidden inputs to pass data -->
                    <input type="hidden" name="shipping_method" id="input_shipping_method" value="">
                    <input type="hidden" name="shipping_cost_val" id="input_shipping_cost_val" value="0">
                </div>

                <!-- Payment Methods Card -->
                <div class="bg-white dark:bg-[#1a202c] rounded-xl border border-slate-200 dark:border-gray-700 p-6 shadow-sm">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">account_balance_wallet</span>
                        Metode Pembayaran
                    </h3>
                    <div class="flex flex-col gap-3">
                        <?php if (empty($data['payment_methods'])): ?>
                            <p class="text-gray-500 text-sm">Tidak ada metode pembayaran yang tersedia.</p>
                        <?php else: ?>
                            <?php foreach ($data['payment_methods'] as $index => $pay): ?>
                                <label class="flex items-center gap-3 p-4 rounded-xl border border-slate-200 dark:border-gray-700 bg-slate-50 dark:bg-gray-800 cursor-pointer hover:border-primary transition-all">
                                    <input <?= $index === 0 ? 'checked' : '' ?> name="metode_pembayaran" type="radio" value="<?= htmlspecialchars($pay['name']) ?>" class="text-primary focus:ring-primary h-5 w-5"/>
                                    <div class="flex flex-col">
                                        <span class="font-bold text-sm text-[#111318] dark:text-white"><?= htmlspecialchars($pay['name']) ?></span>
                                        <span class="text-xs text-gray-500 dark:text-gray-400"><?= htmlspecialchars($pay['description']) ?></span>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>

        <!-- Order Summary Sidebar -->
        <div class="w-full lg:w-96">
            <div class="bg-white dark:bg-[#1a202c] border border-slate-200 dark:border-gray-700 rounded-xl p-6 shadow-sm sticky top-24">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-6">Ringkasan Pesanan</h3>
                
                <div class="divide-y divide-slate-100 dark:divide-gray-800 max-h-[240px] overflow-y-auto pr-2 mb-6">
                    <?php foreach ($data['cart_items'] as $item): ?>
                        <div class="flex gap-3 py-3 items-center">
                            <div class="w-10 h-14 rounded bg-gray-100 dark:bg-gray-800 overflow-hidden shrink-0">
                                <img src="<?= $item['gambar'] ?>" class="w-full h-full object-cover"/>
                            </div>
                            <div class="flex-grow min-w-0">
                                <h4 class="font-bold text-xs text-[#111318] dark:text-white truncate"><?= htmlspecialchars($item['judul']) ?></h4>
                                <p class="text-[10px] text-gray-500 dark:text-gray-400"><?= $item['qty'] ?> x Rp <?= number_format($item['harga'], 0, ',', '.') ?></p>
                            </div>
                            <span class="font-bold text-xs text-[#111318] dark:text-white">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Voucher Form -->
                <div class="mb-6 pt-4 border-t border-slate-200 dark:border-gray-800">
                    <h4 class="text-sm font-bold text-slate-900 dark:text-white mb-2 flex items-center gap-1">
                        <span class="material-symbols-outlined !text-base">local_activity</span> Kupon Diskon
                    </h4>
                    <?php if (isset($_SESSION['voucher'])): ?>
                        <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-3 flex justify-between items-center">
                            <div class="flex flex-col">
                                <span class="font-bold text-green-700 dark:text-green-400 text-sm"><?= htmlspecialchars($_SESSION['voucher']['code']) ?></span>
                                <span class="text-xs text-green-600 dark:text-green-500">Berhasil diterapkan</span>
                            </div>
                            <a href="<?= BASEURL ?>/keranjang/remove_voucher" class="text-gray-400 hover:text-red-500 transition-colors" title="Batalkan Voucher">
                                <span class="material-symbols-outlined !text-xl">cancel</span>
                            </a>
                        </div>
                    <?php else: ?>
                        <form action="<?= BASEURL ?>/keranjang/apply_voucher" method="POST" class="flex gap-2">
                        <?= Csrf::getInputField() ?>
                            <input type="text" name="voucher_code" placeholder="Masukkan kode" required class="flex-1 form-input rounded-lg border-slate-200 dark:border-gray-700 bg-slate-50 dark:bg-gray-800 text-[#111318] dark:text-white p-2.5 text-sm uppercase">
                            <button type="submit" class="bg-gray-800 hover:bg-gray-900 dark:bg-gray-700 dark:hover:bg-gray-600 text-white px-4 rounded-lg text-sm font-bold transition-colors">Terapkan</button>
                        </form>
                    <?php endif; ?>
                </div>

                <div class="space-y-4 text-sm mb-6 border-t border-slate-200 dark:border-gray-800 pt-4">
                    <div class="flex justify-between text-slate-500 dark:text-slate-400 pb-2">
                        <span>Subtotal</span>
                        <span class="font-semibold text-slate-900 dark:text-white">Rp <?= number_format($data['total'], 0, ',', '.') ?></span>
                    </div>
                    <?php if (isset($_SESSION['voucher'])): ?>
                    <div class="flex justify-between text-green-600 pb-2">
                        <span>Diskon (<?= htmlspecialchars($_SESSION['voucher']['code']) ?>)</span>
                        <span class="font-bold">- Rp <?= number_format($_SESSION['voucher']['discount_amount'], 0, ',', '.') ?></span>
                    </div>
                    <?php endif; ?>
                    <?php
                        $discountAmount = isset($_SESSION['voucher']) ? $_SESSION['voucher']['discount_amount'] : 0;
                    ?>
                    <div class="flex justify-between text-slate-500 dark:text-slate-400 pb-2">
                        <span>Biaya Pengiriman</span>
                        <span id="summary_shipping_cost" class="text-green-600 font-bold">Gratis</span>
                    </div>
                    
                    <div class="flex justify-between text-base font-bold pt-2 border-t border-slate-100 dark:border-gray-850">
                        <span>Total Pembayaran</span>
                        <span id="summary_total" class="text-primary text-lg">Rp 0</span>
                    </div>
                </div>

                <!-- Submit Button pointing to main form -->
                <button type="submit" form="checkoutForm" class="w-full bg-primary hover:bg-blue-700 text-white font-bold h-12 rounded-lg shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2">
                    <span>Konfirmasi & Bayar</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    const subtotal = <?= $data['total'] ?>;
    const discount = <?= $discountAmount ?>;
    let currentShippingCost = 0;
    
    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
    }

    function updateTotal(shippingCost = 0) {
        currentShippingCost = parseInt(shippingCost) || 0;
        
        // Update teks ongkir di ringkasan
        const shippingElem = document.getElementById('summary_shipping_cost');
        if (currentShippingCost === 0) {
            shippingElem.textContent = 'Rp 0';
            shippingElem.className = 'text-green-600 font-bold';
        } else {
            shippingElem.textContent = formatRupiah(currentShippingCost).replace(',00', '');
            shippingElem.className = 'font-bold text-slate-900 dark:text-white';
        }

        // Hitung total akhir
        let finalTotal = subtotal + currentShippingCost - discount;
        if (finalTotal < 0) finalTotal = 0;

        // Update total akhir di ringkasan
        document.getElementById('summary_total').textContent = formatRupiah(finalTotal).replace(',00', '');
    }

    // AJAX for RajaOngkir Mock
    document.addEventListener('DOMContentLoaded', () => {
        updateTotal(0);

        const selProvinsi = document.getElementById('provinsi');
        const selKota = document.getElementById('kota');
        const shippingOptions = document.getElementById('shipping_options');
        const kurirBtns = document.querySelectorAll('input[name="courier"]');

        // Fetch Provinsi
        fetch('<?= BASEURL ?>/keranjang/get_provinces')
            .then(res => res.json())
            .then(data => {
                data.forEach(prov => {
                    selProvinsi.innerHTML += `<option value="${prov.id}">${prov.name}</option>`;
                });
            });

        // On Provinsi change
        selProvinsi.addEventListener('change', function() {
            selKota.innerHTML = '<option value="">Pilih Kota</option>';
            selKota.disabled = true;
            shippingOptions.innerHTML = '<p class="text-gray-500 text-sm text-center py-4">Silakan pilih Kota dan Kurir terlebih dahulu.</p>';
            
            if (this.value) {
                fetch('<?= BASEURL ?>/keranjang/get_cities/' + this.value)
                    .then(res => res.json())
                    .then(data => {
                        data.forEach(city => {
                            selKota.innerHTML += `<option value="${city.id}">${city.name}</option>`;
                        });
                        selKota.disabled = false;
                    });
            }
        });
        
        // On Kota or Courier change
        function calculateShipping() {
            const cityId = selKota.value;
            const courierInput = document.querySelector('input[name="courier"]:checked');
            
            if (cityId && courierInput) {
                shippingOptions.innerHTML = '<p class="text-gray-500 text-sm text-center py-4">Menghitung ongkos kirim...</p>';
                
                let formData = new FormData();
                formData.append('city_id', cityId);
                formData.append('courier', courierInput.value);
                formData.append('weight', 1000); // Dummy 1kg
                
                fetch('<?= BASEURL ?>/keranjang/get_shipping_cost', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if(data.status === 'success' && data.services && data.services.length > 0) {
                        let html = '';
                        data.services.forEach((service, index) => {
                            html += `
                                <label class="service-option flex items-center gap-3 p-4 rounded-xl border border-slate-200 dark:border-gray-700 bg-white dark:bg-gray-800 cursor-pointer hover:border-primary transition-all mb-2">
                                    <input type="radio" name="selected_service" value="${service.cost}" data-name="${service.courier_name}" class="text-primary focus:ring-primary h-5 w-5"/>
                                    <div class="flex flex-col flex-1">
                                        <span class="font-bold text-sm text-[#111318] dark:text-white">${service.courier_name}</span>
                                        <span class="text-xs text-gray-500 dark:text-gray-400">${service.description} (${service.estimated})</span>
                                    </div>
                                    <div class="font-bold text-sm text-slate-900 dark:text-white">
                                        ${formatRupiah(service.cost).replace(',00', '')}
                                    </div>
                                </label>
                            `;
                        });
                        shippingOptions.innerHTML = html;
                        
                        // Set up event listeners for the new radio buttons
                        const serviceRadios = shippingOptions.querySelectorAll('input[name="selected_service"]');
                        serviceRadios.forEach(radio => {
                            radio.addEventListener('change', function() {
                                // Reset styling for all options
                                shippingOptions.querySelectorAll('.service-option').forEach(el => {
                                    el.classList.remove('border-primary', 'bg-blue-50', 'dark:bg-blue-900/20');
                                });
                                // Add styling to selected option
                                this.closest('.service-option').classList.add('border-primary', 'bg-blue-50', 'dark:bg-blue-900/20');
                                
                                const cost = this.value;
                                const name = this.getAttribute('data-name');
                                
                                document.getElementById('input_shipping_method').value = name;
                                document.getElementById('input_shipping_cost_val').value = cost;
                                updateTotal(cost);
                            });
                        });
                        
                        // Automatically select the first option
                        if(serviceRadios.length > 0) {
                            serviceRadios[0].click();
                        }
                    } else {
                        shippingOptions.innerHTML = '<p class="text-red-500 text-sm text-center py-4">Gagal menghitung ongkos kirim. Silakan coba kurir lain.</p>';
                    }
                })
                .catch(err => {
                    shippingOptions.innerHTML = '<p class="text-red-500 text-sm text-center py-4">Terjadi kesalahan sistem.</p>';
                });
            }
        }

        selKota.addEventListener('change', calculateShipping);
        
        kurirBtns.forEach(btn => {
            btn.addEventListener('change', function() {
                document.querySelectorAll('.kurir-btn').forEach(el => {
                    el.classList.remove('border-primary', 'bg-blue-50', 'dark:bg-blue-900/20');
                });
                this.parentElement.classList.add('border-primary', 'bg-blue-50', 'dark:bg-blue-900/20');
                calculateShipping();
            });
        });
    });
</script>
