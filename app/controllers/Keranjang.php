<?php
class Keranjang extends Controller {
    public function index() {
        $data['title'] = 'Keranjang Belanja - Ma Chung Press';
        
        $bukuModel = $this->model('Buku_model');
        $data['cart_items'] = [];
        $data['subtotal'] = 0;

        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $id => $qty) {
                $buku = $bukuModel->getBukuById($id);
                if ($buku) {
                    $buku['qty'] = $qty;
                    $buku['subtotal'] = $buku['harga'] * $qty;
                    $data['cart_items'][] = $buku;
                    $data['subtotal'] += $buku['subtotal'];
                }
            }
        }

        $this->view('templates/header', $data);
        $this->view('keranjang/index', $data);
        $this->view('templates/footer', $data);
    }

    public function hapus($id) {
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header('Location: ' . BASEURL . '/keranjang');
        exit;
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['qty'])) {
            foreach ($_POST['qty'] as $id => $qty) {
                $qty = (int)$qty;
                if ($qty <= 0) {
                    unset($_SESSION['cart'][$id]);
                } else {
                    $_SESSION['cart'][$id] = $qty;
                }
            }
            
            // Jika keranjang diupdate, voucher mungkin jadi tidak valid (min_purchase tidak terpenuhi)
            // Hapus voucher agar user apply ulang
            if (isset($_SESSION['voucher'])) {
                unset($_SESSION['voucher']);
                $_SESSION['flash'] = [
                    'type' => 'warning',
                    'message' => 'Kuantitas berubah. Silakan terapkan ulang voucher Anda jika ada.'
                ];
            }
        }
        header('Location: ' . BASEURL . '/keranjang');
        exit;
    }

    public function apply_promo() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $code = trim($_POST['promo_code']);
            $promoModel = $this->model('Promo_model');
            $promo = $promoModel->getPromoByCode($code);

            if ($promo) {
                // Hitung subtotal keranjang
                $subtotal = 0;
                if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                    $bukuModel = $this->model('Buku_model');
                    foreach ($_SESSION['cart'] as $id => $qty) {
                        $buku = $bukuModel->getBukuById($id);
                        if ($buku) {
                            $subtotal += $buku['harga'] * $qty;
                        }
                    }
                }

                if ($subtotal >= $promo['min_purchase']) {
                    $_SESSION['promo'] = [
                        'code' => $promo['code'],
                        'discount' => $promo['discount_amount']
                    ];
                    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Kode promo berhasil digunakan!'];
                } else {
                    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Minimal pembelian untuk promo ini adalah Rp ' . number_format($promo['min_purchase'], 0, ',', '.')];
                }
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Kode promo tidak valid atau sudah kedaluwarsa.'];
            }
        }
        header('Location: ' . BASEURL . '/keranjang');
        exit;
    }

    public function remove_promo() {
        if (isset($_SESSION['promo'])) {
            unset($_SESSION['promo']);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Kode promo berhasil dihapus.'];
        }
        header('Location: ' . BASEURL . '/keranjang');
        exit;
    }

    public function apply_voucher() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['voucher_code'])) {
            // Hitung total belanja saat ini
            $total = 0;
            if (isset($_SESSION['cart'])) {
                $bukuModel = $this->model('Buku_model');
                foreach ($_SESSION['cart'] as $id => $qty) {
                    $buku = $bukuModel->getBukuById($id);
                    if ($buku) {
                        $total += $buku['harga'] * $qty;
                    }
                }
            }

            $voucherModel = $this->model('Voucher_model');
            $result = $voucherModel->checkAndApplyVoucher($_POST['voucher_code'], $total);

            if ($result['status']) {
                $_SESSION['voucher'] = $result['data'];
                $_SESSION['flash'] = [
                    'type' => 'success',
                    'message' => $result['message']
                ];
            } else {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => $result['message']
                ];
            }
        }
        header('Location: ' . BASEURL . '/keranjang/checkout');
        exit;
    }

    public function remove_voucher() {
        if (isset($_SESSION['voucher'])) {
            unset($_SESSION['voucher']);
            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'Voucher berhasil dibatalkan.'
            ];
        }
        header('Location: ' . BASEURL . '/keranjang/checkout');
        exit;
    }

    public function checkout() {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Silakan masuk ke akun Anda terlebih dahulu untuk melanjutkan proses pembayaran.'
            ];
            header('Location: ' . BASEURL . '/user/login');
            exit;
        }

        if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            header('Location: ' . BASEURL . '/keranjang');
            exit;
        }

        $bukuModel = $this->model('Buku_model');
        $data['cart_items'] = [];
        $data['total'] = 0;

        foreach ($_SESSION['cart'] as $id => $qty) {
            $buku = $bukuModel->getBukuById($id);
            if ($buku) {
                $buku['qty'] = $qty;
                $buku['subtotal'] = $buku['harga'] * $qty;
                $data['cart_items'][] = $buku;
                $data['total'] += $buku['subtotal'];
            }
        }

        $data['title'] = 'Proses Pembayaran - Ma Chung Press';
        
        $userModel = $this->model('User_model');
        $data['user'] = $userModel->getUserById($_SESSION['user_id']);

        $data['shipping_methods'] = $this->model('Shipping_model')->getActiveShipping();
        $data['payment_methods'] = $this->model('Payment_model')->getActivePayments();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $pesananModel = $this->model('Pesanan_model');
            
            $invoice = 'INV-' . strtoupper(dechex(time())) . rand(10, 99);
            
            $voucherCode = null;
            $discountAmount = 0;
            $shippingCost = 0;
            $shippingMethodName = null;
            if (!empty($_POST['shipping_method'])) {
                $shippingId = (int)$_POST['shipping_method'];
                // Find shipping cost
                foreach ($data['shipping_methods'] as $sm) {
                    if ($sm['id'] == $shippingId) {
                        $shippingCost = $sm['cost'];
                        $shippingMethodName = $sm['name'];
                        break;
                    }
                }
            }
            
            $finalTotal = $data['total'] + $shippingCost;

            if (isset($_SESSION['voucher'])) {
                $voucherCode = $_SESSION['voucher']['code'];
                $discountAmount = $_SESSION['voucher']['discount_amount'];
                $finalTotal = max(0, $finalTotal - $discountAmount);
            }

            // Affiliate calculation
            $affiliate_id = null;
            $commission_amount = 0;
            
            if (isset($_SESSION['aff_code'])) {
                $userModel = $this->model('User_model');
                $affiliateUser = $userModel->getUserByAffiliateCode($_SESSION['aff_code']);
                
                // Jangan berikan komisi ke diri sendiri
                if ($affiliateUser && $affiliateUser['id'] != $_SESSION['user_id']) {
                    $affiliate_id = $affiliateUser['id'];
                    // 10% dari total belanja BUKU (bukan termasuk ongkir)
                    // finalTotal disini sudah dikurangi diskon, tapi ditambah ongkir.
                    // Hitung 10% dari total harga buku setelah diskon voucher.
                    $bookTotalAfterDiscount = max(0, $data['total'] - $discountAmount);
                    $commission_amount = $bookTotalAfterDiscount * 0.10;
                }
            }

            $orderData = [
                'user_id' => $_SESSION['user_id'],
                'invoice' => $invoice,
                'total' => $finalTotal,
                'nama_penerima' => trim($_POST['nama_penerima']),
                'alamat_penerima' => trim($_POST['alamat_penerima']),
                'telepon_penerima' => trim($_POST['telepon_penerima']),
                'kota' => trim($_POST['kota']),
                'kode_pos' => trim($_POST['kode_pos']),
                'metode_pembayaran' => trim($_POST['metode_pembayaran']),
                'status_pembayaran' => 'Belum Bayar',
                'voucher_code' => $voucherCode,
                'discount_amount' => $discountAmount,
                'shipping_method' => $shippingMethodName,
                'shipping_cost' => $shippingCost,
                'affiliate_id' => $affiliate_id,
                'commission_amount' => $commission_amount
            ];

            $orderItems = [];
            foreach ($data['cart_items'] as $item) {
                $orderItems[] = [
                    'book_id' => $item['id'],
                    'qty' => $item['qty'],
                    'harga' => $item['harga']
                ];
            }

            $orderId = $pesananModel->createOrder($orderData, $orderItems);

            if ($orderId) {
                if ($voucherCode) {
                    $this->model('Voucher_model')->incrementUsage($voucherCode);
                    unset($_SESSION['voucher']);
                }
                unset($_SESSION['cart']);
                
                // Hapus cookie session affiliate setelah pesanan berhasil agar tidak terus terusan
                if (isset($_SESSION['aff_code'])) {
                    unset($_SESSION['aff_code']);
                }
                
                header('Location: ' . BASEURL . '/keranjang/selesai/' . $invoice);
                exit;
            } else {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Gagal memproses pesanan Anda. Silakan coba lagi.'
                ];
                header('Location: ' . BASEURL . '/keranjang/checkout');
                exit;
            }
        }

        $this->view('templates/header', $data);
        $this->view('keranjang/checkout', $data);
        $this->view('templates/footer', $data);
    }

    public function selesai($invoice = null) {
        if (!$invoice) {
            header('Location: ' . BASEURL);
            exit;
        }

        $pesananModel = $this->model('Pesanan_model');
        $order = $pesananModel->getOrderByInvoice($invoice);

        if (!$order) {
            header('Location: ' . BASEURL);
            exit;
        }

        $data['title'] = 'Konfirmasi Pesanan - Ma Chung Press';
        $data['order'] = $order;

        $this->view('templates/header', $data);
        $this->view('keranjang/confirmation', $data);
        $this->view('templates/footer', $data);
    }

    public function konfirmasi($orderId = null) {
        if (!isset($_SESSION['user_id']) || !$orderId) {
            header('Location: ' . BASEURL . '/user/profil');
            exit;
        }

        // Logic konfirmasi dipindahkan ke controller lain atau dihapus karena fiktif
    }

    // --- REAL RAJAONGKIR API ENDPOINTS ---
    
    private function curl_request($url, $method = 'GET', $postfields = '') {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_POSTFIELDS => $postfields,
            CURLOPT_HTTPHEADER => array(
                "content-type: application/x-www-form-urlencoded",
                "key: " . RAJAONGKIR_API_KEY
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            return false;
        } else {
            return json_decode($response, true);
        }
    }

    public function get_provinces() {
        header('Content-Type: application/json');
        
        $response = $this->curl_request("https://api.rajaongkir.com/starter/province");
        $provinces = [];
        
        if ($response && isset($response['rajaongkir']['results'])) {
            foreach ($response['rajaongkir']['results'] as $prov) {
                $provinces[] = [
                    'id' => $prov['province_id'],
                    'name' => $prov['province']
                ];
            }
        }
        
        echo json_encode($provinces);
        exit;
    }

    public function get_cities($provinceId = null) {
        header('Content-Type: application/json');
        if (!$provinceId) {
            echo json_encode([]);
            exit;
        }

        $response = $this->curl_request("https://api.rajaongkir.com/starter/city?province=" . $provinceId);
        $cities = [];
        
        if ($response && isset($response['rajaongkir']['results'])) {
            foreach ($response['rajaongkir']['results'] as $city) {
                $type = $city['type'] == 'Kabupaten' ? 'Kab. ' : 'Kota ';
                $cities[] = [
                    'id' => $city['city_id'],
                    'name' => $type . $city['city_name']
                ];
            }
        }

        echo json_encode($cities);
        exit;
    }

    public function get_shipping_cost() {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cityId = $_POST['city_id'];
            $courier = $_POST['courier'];
            
            // Hitung berat asli berdasarkan keranjang
            $totalWeight = 0;
            if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                foreach ($_SESSION['cart'] as $id => $qty) {
                    $totalWeight += (300 * $qty); // Asumsi 300 gram per buku
                }
            }
            if ($totalWeight == 0) $totalWeight = 300; // minimum weight
            
            $postfields = "origin=" . RAJAONGKIR_ORIGIN_CITY . "&destination=" . $cityId . "&weight=" . $totalWeight . "&courier=" . $courier;
            
            $response = $this->curl_request("https://api.rajaongkir.com/starter/cost", "POST", $postfields);
            
            if ($response && isset($response['rajaongkir']['results'][0]['costs'])) {
                $services = [];
                $courierName = strtoupper($response['rajaongkir']['results'][0]['code']);
                
                foreach ($response['rajaongkir']['results'][0]['costs'] as $cost) {
                    $services[] = [
                        'service' => $cost['service'],
                        'description' => $cost['description'],
                        'cost' => $cost['cost'][0]['value'],
                        'estimated' => $cost['cost'][0]['etd'] . ' Hari',
                        'courier_name' => $courierName . ' - ' . $cost['service']
                    ];
                }
                
                echo json_encode([
                    'status' => 'success',
                    'services' => $services
                ]);
            } else {
                echo json_encode(['status' => 'error']);
            }
            exit;
        }
        echo json_encode(['status' => 'error']);
        exit;
    }
}
