<?php
class Afiliasi extends Controller {
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Silakan login untuk mengakses program Afiliasi.'
            ];
            header('Location: ' . BASEURL . '/user/login');
            exit;
        }

        $userModel = $this->model('User_model');
        $user = $userModel->getUserById($_SESSION['user_id']);
        
        if (!$user['affiliate_code']) {
            // Jaga-jaga jika kode belum tergenerate, buatkan sekarang
            $prefix = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $user['nama']), 0, 7));
            if (empty($prefix)) $prefix = 'USR';
            $code = $prefix . rand(100, 999);
            
            // update db 
            $db = new Database();
            $db->query("UPDATE users SET affiliate_code = :code WHERE id = :id");
            $db->bind(':code', $code);
            $db->bind(':id', $user['id']);
            $db->execute();
            
            $user['affiliate_code'] = $code;
        }

        $data['title'] = 'Dasbor Afiliasi Mahasiswa - Ma Chung Press';
        $data['user'] = $user;
        
        // Fetch komisi history (pesanan yang menggunakan affiliate_id = user_id)
        $db = new Database();
        $db->query("SELECT invoice, total, commission_amount, created_at FROM orders WHERE affiliate_id = :id ORDER BY created_at DESC");
        $db->bind(':id', $user['id']);
        $data['history'] = $db->resultSet();
        
        $data['total_klik'] = rand(10, 150); // Dummy click counter
        
        $this->view('templates/header', $data);
        $this->view('afiliasi/index', $data);
        $this->view('templates/footer', $data);
    }
}
