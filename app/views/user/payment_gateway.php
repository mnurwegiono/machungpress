<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['title'] ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
        .slide-up { animation: slideUp 0.5s ease-out forwards; }
        @keyframes slideUp {
            from { transform: translateY(100%); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    
    <div class="max-w-md w-full bg-white rounded-2xl shadow-2xl overflow-hidden slide-up border border-gray-100 relative">
        
        <!-- Header -->
        <div class="bg-blue-600 p-6 text-white text-center relative">
            <a href="<?= BASEURL ?>/user/profil" class="absolute left-4 top-1/2 -translate-y-1/2 w-8 h-8 flex items-center justify-center rounded-full hover:bg-white/20 transition-colors">
                <span class="material-symbols-outlined text-white">close</span>
            </a>
            <h1 class="font-bold text-lg tracking-wide">MA CHUNG PRESS PAY</h1>
            <p class="text-blue-100 text-sm mt-1">Selesaikan pembayaran Anda</p>
        </div>

        <!-- Order Detail -->
        <div class="p-6 border-b border-gray-100 bg-gray-50/50">
            <div class="flex justify-between items-center mb-2">
                <span class="text-sm text-gray-500 font-medium">Total Tagihan</span>
                <span class="text-xs font-bold bg-blue-100 text-blue-700 px-2 py-0.5 rounded">ID Pesanan: <?= $data['pesanan']['invoice'] ?></span>
            </div>
            <div class="text-3xl font-black text-gray-900">
                Rp <?= number_format($data['pesanan']['total'], 0, ',', '.') ?>
            </div>
            <div class="mt-4 flex items-center gap-2 text-sm text-amber-600 font-medium bg-amber-50 p-3 rounded-lg border border-amber-100">
                <span class="material-symbols-outlined !text-lg">timer</span>
                Selesaikan dalam <span id="countdown" class="font-bold">24:00:00</span>
            </div>
        </div>

        <!-- Payment Methods -->
        <div class="p-6">
            <h3 class="text-sm font-bold text-gray-900 mb-4">Pilih Metode Pembayaran</h3>
            
            <form id="payment-form" action="<?= BASEURL ?>/user/process_payment/<?= $data['pesanan']['id'] ?>" method="POST">
                <div class="space-y-3">
                    
                    <label class="flex items-center justify-between p-4 border border-gray-200 rounded-xl cursor-pointer hover:border-blue-500 hover:bg-blue-50 transition-all peer-checked:border-blue-500 peer-checked:ring-1 peer-checked:ring-blue-500">
                        <div class="flex items-center gap-4">
                            <input type="radio" name="method" value="qris" class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500" required>
                            <span class="font-bold text-gray-900">QRIS (GoPay, OVO, Dana)</span>
                        </div>
                        <span class="material-symbols-outlined text-gray-400">qr_code_scanner</span>
                    </label>

                    <label class="flex items-center justify-between p-4 border border-gray-200 rounded-xl cursor-pointer hover:border-blue-500 hover:bg-blue-50 transition-all peer-checked:border-blue-500 peer-checked:ring-1 peer-checked:ring-blue-500">
                        <div class="flex items-center gap-4">
                            <input type="radio" name="method" value="bca" class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                            <span class="font-bold text-gray-900">BCA Virtual Account</span>
                        </div>
                        <span class="material-symbols-outlined text-gray-400">account_balance</span>
                    </label>

                    <label class="flex items-center justify-between p-4 border border-gray-200 rounded-xl cursor-pointer hover:border-blue-500 hover:bg-blue-50 transition-all peer-checked:border-blue-500 peer-checked:ring-1 peer-checked:ring-blue-500">
                        <div class="flex items-center gap-4">
                            <input type="radio" name="method" value="mandiri" class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                            <span class="font-bold text-gray-900">Mandiri Virtual Account</span>
                        </div>
                        <span class="material-symbols-outlined text-gray-400">account_balance</span>
                    </label>

                </div>

                <div class="mt-8">
                    <button type="submit" id="pay-btn" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold h-14 rounded-xl shadow-lg hover:shadow-xl transition-all flex items-center justify-center gap-2">
                        <span>Bayar Sekarang</span>
                        <span class="material-symbols-outlined">lock</span>
                    </button>
                    <p class="text-center text-xs text-gray-400 mt-4 flex items-center justify-center gap-1">
                        <span class="material-symbols-outlined !text-[14px]">shield</span>
                        Pembayaran dijamin aman dan terenkripsi
                    </p>
                </div>
            </form>
        </div>
    </div>

    <!-- Processing Overlay -->
    <div id="processing-overlay" class="fixed inset-0 bg-white/90 backdrop-blur-sm z-50 hidden flex-col items-center justify-center">
        <div class="w-16 h-16 border-4 border-blue-200 border-t-blue-600 rounded-full animate-spin mb-4"></div>
        <h2 class="text-xl font-bold text-gray-900">Memproses Pembayaran...</h2>
        <p class="text-gray-500 mt-2">Mohon jangan tutup halaman ini.</p>
    </div>

    <script>
        // Simple countdown timer for 24 hours
        let time = 24 * 3600;
        const countdownEl = document.getElementById('countdown');
        
        setInterval(() => {
            let h = Math.floor(time / 3600);
            let m = Math.floor((time % 3600) / 60);
            let s = time % 60;
            
            countdownEl.textContent = 
                `${h.toString().padStart(2, '0')}:${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
            time--;
        }, 1000);

        // Form submit animation
        document.getElementById('payment-form').addEventListener('submit', function(e) {
            e.preventDefault();
            document.getElementById('processing-overlay').classList.remove('hidden');
            document.getElementById('processing-overlay').classList.add('flex');
            
            // Simulate network delay for effect
            setTimeout(() => {
                this.submit();
            }, 2000);
        });

        // Add styling for selected radio container
        const radios = document.querySelectorAll('input[type="radio"]');
        radios.forEach(radio => {
            radio.addEventListener('change', function() {
                // Reset all
                document.querySelectorAll('label').forEach(lbl => {
                    lbl.classList.remove('border-blue-500', 'bg-blue-50', 'ring-1', 'ring-blue-500');
                });
                // Add to checked
                if(this.checked) {
                    this.closest('label').classList.add('border-blue-500', 'bg-blue-50', 'ring-1', 'ring-blue-500');
                }
            });
        });
    </script>
</body>
</html>
