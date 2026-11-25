<?php
class User extends Controller {
    public function lupa_password() {
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/user/profil');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email']);
            $userModel = $this->model('User_model');
            $user = $userModel->getUserByEmail($email);

            if ($user) {
                // Generate secure token
                $token = bin2hex(random_bytes(32));
                $tokenModel = $this->model('Token_model');
                
                if ($tokenModel->createToken($email, $token)) {
                    // In a real application, send an email here.
                    // For this local demo, we'll just show the link in a flash message.
                    $resetLink = BASEURL . '/user/reset_password/' . $token;
                    $_SESSION['flash'] = [
                        'type' => 'success',
                        'message' => 'Link pemulihan: <a href="'.$resetLink.'" class="underline font-bold">Klik Disini untuk Reset</a>'
                    ];
                } else {
                    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Terjadi kesalahan sistem.'];
                }
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Email tidak ditemukan di sistem kami.'];
            }
            
            header('Location: ' . BASEURL . '/user/lupa_password');
            exit;
        }

        $data['title'] = 'Lupa Kata Sandi - Ma Chung Press';
        $this->view('templates/header', $data);
        $this->view('user/lupa_password', $data);
        $this->view('templates/footer', $data);
    }

    public function reset_password($token = null) {
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/user/profil');
            exit;
        }

        if (!$token) {
            header('Location: ' . BASEURL . '/user/login');
            exit;
        }

        $tokenModel = $this->model('Token_model');
        $tokenData = $tokenModel->getToken($token);

        if (!$tokenData) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Token reset tidak valid atau sudah kedaluwarsa.'];
            header('Location: ' . BASEURL . '/user/lupa_password');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = trim($_POST['password']);
            $confirm = trim($_POST['confirm']);

            if ($password !== $confirm) {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Konfirmasi password tidak cocok.'];
                header('Location: ' . BASEURL . '/user/reset_password/' . $token);
                exit;
            }

            // Hash new password and update
            $userModel = $this->model('User_model');
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            if ($userModel->updatePasswordByEmail($tokenData['email'], $hashedPassword)) {
                $tokenModel->deleteToken($token);
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Kata sandi berhasil diubah! Silakan login.'];
                header('Location: ' . BASEURL . '/user/login');
                exit;
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal mengubah kata sandi.'];
            }
        }

        $data['title'] = 'Reset Kata Sandi - Ma Chung Press';
        $data['token'] = $token;
        $this->view('templates/header', $data);
        $this->view('user/reset_password', $data);
        $this->view('templates/footer', $data);
    }

    public function login() {
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/user/profil');
            exit;
        }

        $data['title'] = 'Masuk / Daftar - Ma Chung Press';
        
        $this->view('templates/header', $data);
        $this->view('user/login', $data);
        $this->view('templates/footer', $data);
    }

    public function auth() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);

            $userModel = $this->model('User_model');
            $user = $userModel->getUserByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_nama'] = $user['nama'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_foto'] = $user['foto'];

                // Redirect based on role
                if ($user['role'] === 'admin') {
                    header('Location: ' . BASEURL . '/admin');
                } else {
                    header('Location: ' . BASEURL . '/user/profil');
                }
                exit;
            } else {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Email atau Password salah.'
                ];
                header('Location: ' . BASEURL . '/user/login');
                exit;
            }
        }
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = trim($_POST['nama']);
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);
            $confirm = trim($_POST['confirm']);

            if ($password !== $confirm) {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Konfirmasi password tidak cocok.'
                ];
                header('Location: ' . BASEURL . '/user/login');
                exit;
            }

            $userModel = $this->model('User_model');
            $existing = $userModel->getUserByEmail($email);
            if ($existing) {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Email sudah terdaftar.'
                ];
                header('Location: ' . BASEURL . '/user/login');
                exit;
            }

            $regData = [
                'nama' => $nama,
                'email' => $email,
                'password' => $password
            ];

            if ($userModel->register($regData)) {
                $_SESSION['flash'] = [
                    'type' => 'success',
                    'message' => 'Akun berhasil dibuat! Silakan masuk menggunakan email Anda.'
                ];
            } else {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Pendaftaran gagal.'
                ];
            }
            header('Location: ' . BASEURL . '/user/login');
            exit;
        }
    }

    public function profil() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/user/login');
            exit;
        }

        $userModel = $this->model('User_model');
        $user = $userModel->getUserById($_SESSION['user_id']);
        $_SESSION['user_role'] = $user['role'];

        $pesananModel = $this->model('Pesanan_model');
        $manuskripModel = $this->model('Manuskrip_model');

        $data['user'] = $user;
        $data['title'] = 'Akun Saya - Ma Chung Press';
        $data['pesanan'] = $pesananModel->getOrdersByUserId($_SESSION['user_id']);
        $data['manuskrip'] = $manuskripModel->getManuskripByUserId($_SESSION['user_id']);
        
        if ($user['role'] === 'reviewer') {
            $data['reviewer_tasks'] = $manuskripModel->getAllManuskripInReview();
        } else {
            $data['reviewer_tasks'] = [];
        }

        if ($user['role'] === 'editor') {
            $data['editor_manuscripts'] = $manuskripModel->getAllManuskrip();
        } else {
            $data['editor_manuscripts'] = [];
        }

        $this->view('templates/header', $data);
        $this->view('user/profil', $data);
        $this->view('templates/footer', $data);
    }

    public function payment_gateway($order_id = null) {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/user/login');
            exit;
        }

        if (!$order_id) {
            header('Location: ' . BASEURL . '/user/profil');
            exit;
        }

        $pesananModel = $this->model('Pesanan_model');
        $pesanan = $pesananModel->getOrderById($order_id);

        if (!$pesanan || $pesanan['user_id'] != $_SESSION['user_id'] || $pesanan['status_pembayaran'] !== 'Belum Bayar') {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Pesanan tidak valid atau sudah dibayar.'];
            header('Location: ' . BASEURL . '/user/profil');
            exit;
        }

        $data['title'] = 'Payment Gateway - Ma Chung Press';
        $data['pesanan'] = $pesanan;
        
        // Hide standard header/footer for the payment gateway UI
        $this->view('user/payment_gateway', $data);
    }

    public function process_payment($order_id = null) {
        if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASEURL . '/user/login');
            exit;
        }

        if (!$order_id) {
            header('Location: ' . BASEURL . '/user/profil');
            exit;
        }

        $pesananModel = $this->model('Pesanan_model');
        $pesanan = $pesananModel->getOrderById($order_id);

        if ($pesanan && $pesanan['user_id'] == $_SESSION['user_id'] && $pesanan['status_pembayaran'] === 'Belum Bayar') {
            // Simulate successful payment processing
            $pesananModel->updatePaymentStatus($order_id, 'Sudah Bayar');
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Pembayaran berhasil! Terima kasih atas pesanan Anda.'];
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal memproses pembayaran.'];
        }

        header('Location: ' . BASEURL . '/user/profil');
        exit;
    }

    public function update() {
        if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASEURL . '/user/login');
            exit;
        }

        $userModel = $this->model('User_model');
        
        $updateData = [
            'id' => $_SESSION['user_id'],
            'nama' => trim($_POST['nama']),
            'telepon' => trim($_POST['telepon']),
            'alamat' => trim($_POST['alamat'])
        ];

        // Handle profile photo upload if provided
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['foto']['tmp_name'];
            $fileName = $_FILES['foto']['name'];
            $fileNameCmps = explode(".", $fileName);
            $fileExtension = strtolower(end($fileNameCmps));
            
            $allowedExtensions = ['jpg', 'jpeg', 'png'];
            if (in_array($fileExtension, $allowedExtensions)) {
                $uploadFileDir = __DIR__ . '/../../public/uploads/';
                if (!is_dir($uploadFileDir)) {
                    mkdir($uploadFileDir, 0755, true);
                }
                
                $newFileName = 'avatar_' . $_SESSION['user_id'] . '.' . $fileExtension;
                $dest_path = $uploadFileDir . $newFileName;
                
                if (move_uploaded_file($fileTmpPath, $dest_path)) {
                    $updateData['foto'] = BASEURL . '/public/uploads/' . $newFileName;
                    $_SESSION['user_foto'] = $updateData['foto'];
                }
            }
        }

        if ($userModel->updateProfile($updateData)) {
            $_SESSION['user_nama'] = $updateData['nama'];
            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'Profil berhasil diperbarui!'
            ];
        } else {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Gagal memperbarui profil.'
            ];
        }

        header('Location: ' . BASEURL . '/user/profil');
        exit;
    }

    public function logout() {
        unset($_SESSION['user_id']);
        unset($_SESSION['user_nama']);
        unset($_SESSION['user_email']);
        unset($_SESSION['user_foto']);
        session_destroy();
        
        header('Location: ' . BASEURL);
        exit;
    }

    public function upload_bukti() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order_id']) && isset($_FILES['payment_proof'])) {
            $orderId = $_POST['order_id'];
            $file = $_FILES['payment_proof'];
            
            // Validasi file (gambar)
            $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
            if (!in_array($file['type'], $allowedTypes)) {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Format file tidak didukung. Harap unggah gambar (JPG/PNG).'];
                header('Location: ' . BASEURL . '/user/pesanan');
                exit;
            }

            if ($file['size'] > 2 * 1024 * 1024) { // 2MB max
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Ukuran file terlalu besar. Maksimal 2MB.'];
                header('Location: ' . BASEURL . '/user/pesanan');
                exit;
            }

            $fileName = uniqid() . '-' . basename($file['name']);
            $targetPath = $_SERVER['DOCUMENT_ROOT'] . '/machungpress/public/uploads/payments/' . $fileName;

            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                $this->model('Pesanan_model')->updatePaymentProof($orderId, $fileName);
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Bukti pembayaran berhasil diunggah. Menunggu konfirmasi admin.'];
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal mengunggah file. Silakan coba lagi.'];
            }
        }
        header('Location: ' . BASEURL . '/user/pesanan');
        exit;
    }
    public function royalti() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/user/login');
            exit;
        }

        $userModel = $this->model('User_model');
        $user = $userModel->getUserById($_SESSION['user_id']);
        
        $data['user'] = $user;
        $data['title'] = 'Royalti Saya - Ma Chung Press';
        
        $this->model('Royalty_model');
        $royaltyModel = new Royalty_model();
        
        $data['royalties'] = $royaltyModel->getRoyaltiesByAuthor($_SESSION['user_id']);
        $data['stats'] = $royaltyModel->getRoyaltyStats($_SESSION['user_id']);

        $this->view('templates/header', $data);
        $this->view('user/royalti', $data);
        $this->view('templates/footer', $data);
    }

    public function invoice($id_pesanan = null) {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/user/login');
            exit;
        }

        if (!$id_pesanan) {
            header('Location: ' . BASEURL . '/user/profil');
            exit;
        }

        $pesananModel = $this->model('Pesanan_model');
        // Ensure user can only view their own invoice unless admin
        if ($_SESSION['user_role'] !== 'admin') {
            $pesanan = $pesananModel->getOrderById($id_pesanan);
            if (!$pesanan || $pesanan['user_id'] != $_SESSION['user_id']) {
                header('Location: ' . BASEURL . '/user/profil');
                exit;
            }
        } else {
            $pesanan = $pesananModel->getOrderById($id_pesanan);
        }

        if (!$pesanan) {
            header('Location: ' . BASEURL . '/user/profil');
            exit;
        }

        $data['pesanan'] = $pesanan;
        $data['items'] = $pesananModel->getOrderItems($id_pesanan);
        $data['user'] = $this->model('User_model')->getUserById($pesanan['user_id']);

        $this->view('user/invoice', $data);
    }
}
