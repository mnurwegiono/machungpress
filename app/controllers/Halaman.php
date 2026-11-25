<?php
class Halaman extends Controller {
    public function tentang() {
        $data['title'] = 'Tentang Kami - Ma Chung Press';
        $this->view('templates/header', $data);
        $this->view('halaman/tentang', $data);
        $this->view('templates/footer', $data);
    }

    public function kontak() {
        $data['title'] = 'Hubungi Kami - Ma Chung Press';
        
        // Handle contact form submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $msgModel = $this->model('Message_model');
            if ($msgModel->insertMessage($_POST) > 0) {
                $_SESSION['flash'] = [
                    'type' => 'success',
                    'message' => 'Pesan Anda berhasil dikirim. Terima kasih telah menghubungi kami!'
                ];
            } else {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Terjadi kesalahan saat mengirim pesan. Silakan coba lagi.'
                ];
            }
            header('Location: ' . BASEURL . '/halaman/kontak');
            exit;
        }

        $this->view('templates/header', $data);
        $this->view('halaman/kontak', $data);
        $this->view('templates/footer', $data);
    }

    public function faq() {
        $data['title'] = 'Pusat Bantuan & FAQ - Ma Chung Press';
        $this->view('templates/header', $data);
        $this->view('halaman/faq', $data);
        $this->view('templates/footer', $data);
    }

    public function syarat() {
        $data['title'] = 'Syarat & Ketentuan - Ma Chung Press';
        $this->view('templates/header', $data);
        $this->view('halaman/syarat', $data);
        $this->view('templates/footer', $data);
    }

    public function pengiriman() {
        $data['title'] = 'Kebijakan Pengiriman - Ma Chung Press';
        $this->view('templates/header', $data);
        $this->view('halaman/pengiriman', $data);
        $this->view('templates/footer', $data);
    }

    public function pembayaran() {
        $data['title'] = 'Metode Pembayaran - Ma Chung Press';
        $this->view('templates/header', $data);
        $this->view('halaman/pembayaran', $data);
        $this->view('templates/footer', $data);
    }

    public function lacak() {
        $data['title'] = 'Lacak Pesanan - Ma Chung Press';
        $data['order'] = null;
        $data['error'] = null;

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['invoice'])) {
            $invoice = trim($_POST['invoice']);
            if (empty($invoice)) {
                $data['error'] = 'Silakan masukkan Nomor Invoice.';
            } else {
                require_once __DIR__ . '/../models/Pesanan_model.php';
                $pesananModel = new Pesanan_model();
                $order = $pesananModel->getOrderByInvoice($invoice);
                if ($order) {
                    $data['order'] = $order;
                } else {
                    $data['error'] = 'Pesanan dengan Nomor Invoice tersebut tidak ditemukan.';
                }
            }
        }

        $this->view('templates/header', $data);
        $this->view('halaman/lacak', $data);
        $this->view('templates/footer', $data);
    }

    public function gallery() {
        $data['title'] = 'Galeri & Kegiatan - Ma Chung Press';
        $this->view('templates/header', $data);
        $this->view('halaman/gallery', $data);
        $this->view('templates/footer', $data);
    }
}
