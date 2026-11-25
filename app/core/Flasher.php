<?php

class Flasher {
    public static function setFlash($pesan, $aksi, $tipe) {
        $_SESSION['flash'] = [
            'pesan' => $pesan,
            'aksi'  => $aksi,
            'tipe'  => $tipe
        ];
    }

    public static function flash() {
        if( isset($_SESSION['flash']) ) {
            $type = isset($_SESSION['flash']['type']) ? $_SESSION['flash']['type'] : (isset($_SESSION['flash']['tipe']) ? $_SESSION['flash']['tipe'] : 'success');
            $message = isset($_SESSION['flash']['message']) ? $_SESSION['flash']['message'] : (isset($_SESSION['flash']['pesan']) ? $_SESSION['flash']['pesan'] . ' ' . $_SESSION['flash']['aksi'] : '');
            
            $icon = 'info';
            $bgColor = 'bg-blue-600';
            $textColor = 'text-white';
            
            if ($type === 'success') {
                $icon = 'check_circle';
                $bgColor = 'bg-emerald-600';
            } elseif ($type === 'danger' || $type === 'error') {
                $icon = 'error';
                $bgColor = 'bg-red-600';
            } elseif ($type === 'warning') {
                $icon = 'warning';
                $bgColor = 'bg-amber-500';
            }

            // The Toast Container
            echo '<div id="toast-notification" class="fixed bottom-6 right-6 z-[100] flex items-center w-full max-w-xs p-4 space-x-3 text-gray-500 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-100 dark:border-gray-700 transform transition-all duration-500 translate-y-20 opacity-0" role="alert">
                    <div class="inline-flex items-center justify-center shrink-0 w-8 h-8 rounded-lg ' . $bgColor . ' ' . $textColor . '">
                        <span class="material-symbols-outlined !text-[20px]">' . $icon . '</span>
                    </div>
                    <div class="ms-3 text-sm font-semibold text-gray-900 dark:text-white">
                        ' . htmlspecialchars($message) . '
                    </div>
                    <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-white dark:bg-gray-800 text-gray-400 hover:text-gray-900 dark:hover:text-white rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 dark:hover:bg-gray-700 inline-flex items-center justify-center h-8 w-8 transition-colors" data-dismiss-target="#toast-notification" aria-label="Close">
                        <span class="material-symbols-outlined !text-[18px]">close</span>
                    </button>
                  </div>';
                  
            // The Script to animate and auto-hide
            echo '<script>
                    document.addEventListener("DOMContentLoaded", function() {
                        const toast = document.getElementById("toast-notification");
                        if (toast) {
                            // Show toast
                            setTimeout(() => {
                                toast.classList.remove("translate-y-20", "opacity-0");
                                toast.classList.add("translate-y-0", "opacity-100");
                            }, 100);
                            
                            // Hide toast after 3 seconds
                            setTimeout(() => {
                                closeToast(toast);
                            }, 3000);
                            
                            // Close button click
                            const closeBtn = toast.querySelector("button");
                            if (closeBtn) {
                                closeBtn.addEventListener("click", () => closeToast(toast));
                            }
                        }
                        
                        function closeToast(el) {
                            el.classList.remove("translate-y-0", "opacity-100");
                            el.classList.add("translate-y-20", "opacity-0");
                            setTimeout(() => el.remove(), 500); // Wait for transition
                        }
                    });
                  </script>';

            unset($_SESSION['flash']);
        }
    }
}
