<?php
class Admin extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            header('Location: ' . BASEURL . '/user/login');
            exit;
        }
    }

    public function index() {
        $data['title'] = 'Dasbor Admin - Ma Chung Press';
        
        // Dapatkan statistik
        $bukuModel = $this->model('Buku_model');
        $beritaModel = $this->model('Berita_model');
        $manuskripModel = $this->model('Manuskrip_model');
        $pesananModel = $this->model('Pesanan_model');
        
        $data['total_buku'] = count($bukuModel->getAllBuku());
        $data['total_berita'] = count($beritaModel->getAllBerita());
        $data['total_manuskrip'] = count($manuskripModel->getAllManuskrip());
        
        $pesanans = $pesananModel->getAllOrders();
        $data['total_pesanan'] = count($pesanans);
        $data['total_pendapatan'] = $pesananModel->getTotalPendapatan();
        
        $statusCounts = $manuskripModel->getManuskripStatusCount();
        $data['manuskrip_status'] = [];
        foreach ($statusCounts as $row) {
            $data['manuskrip_status'][$row['status']] = $row['count'];
        }
        
        $this->view('templates/admin_header', $data);
        $this->view('admin/index', $data);
        $this->view('templates/admin_footer');
    }

    // ==========================================
    // MANAJEMEN BUKU
    // ==========================================

    public function buku() {
        $data['title'] = 'Manajemen Buku - Admin';
        $bukuModel = $this->model('Buku_model');
        $data['buku'] = $bukuModel->getAllBuku();
        
        // Fetch categories for Buku
        $data['kategori'] = $this->model('Kategori_model')->getCategoriesByType('Buku');

        $this->view('templates/admin_header', $data);
        $this->view('admin/buku', $data);
        $this->view('templates/admin_footer');
    }

    public function tambah_buku() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'judul' => $_POST['judul'],
                'penulis' => $_POST['penulis'],
                'isbn' => $_POST['isbn'],
                'penerbit' => $_POST['penerbit'],
                'tahun_terbit' => $_POST['tahun_terbit'],
                'kategori' => $_POST['kategori'],
                'harga' => $_POST['harga'],
                'stok' => $_POST['stok'],
                'deskripsi' => $_POST['deskripsi'],
                'halaman' => $_POST['halaman'],
                'ukuran' => $_POST['ukuran'],
                'is_open_access' => isset($_POST['is_open_access']) ? 1 : 0,
                'is_preorder' => isset($_POST['is_preorder']) ? 1 : 0,
                'preorder_target' => isset($_POST['preorder_target']) ? (int)$_POST['preorder_target'] : 0,
                'is_bundle' => isset($_POST['is_bundle']) ? 1 : 0,
                'gambar' => BASEURL . '/public/uploads/candi.png' // Default image
            ];

            // Handle file upload
            if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
                $target_dir = "public/uploads/";
                $file_name = time() . '_' . basename($_FILES["gambar"]["name"]);
                $target_file = $target_dir . $file_name;
                
                if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
                    $data['gambar'] = BASEURL . '/' . $target_file;
                }
            }

            if ($this->model('Buku_model')->tambahBuku($data)) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Buku berhasil ditambahkan.'];
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Buku gagal ditambahkan.'];
            }
            header('Location: ' . BASEURL . '/admin/buku');
            exit;
        }
    }

    public function ubah_buku() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'id' => $_POST['id'],
                'judul' => $_POST['judul'],
                'penulis' => $_POST['penulis'],
                'isbn' => $_POST['isbn'],
                'penerbit' => $_POST['penerbit'],
                'tahun_terbit' => $_POST['tahun_terbit'],
                'kategori' => $_POST['kategori'],
                'harga' => $_POST['harga'],
                'stok' => $_POST['stok'],
                'deskripsi' => $_POST['deskripsi'],
                'halaman' => $_POST['halaman'],
                'ukuran' => $_POST['ukuran'],
                'is_open_access' => isset($_POST['is_open_access']) ? 1 : 0,
                'is_preorder' => isset($_POST['is_preorder']) ? 1 : 0,
                'preorder_target' => isset($_POST['preorder_target']) ? (int)$_POST['preorder_target'] : 0,
                'is_bundle' => isset($_POST['is_bundle']) ? 1 : 0,
                'gambar' => ''
            ];

            // Handle file upload
            if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
                $target_dir = "public/uploads/";
                $file_name = time() . '_' . basename($_FILES["gambar"]["name"]);
                $target_file = $target_dir . $file_name;
                
                if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
                    $data['gambar'] = BASEURL . '/' . $target_file;
                }
            }

            if ($this->model('Buku_model')->updateBuku($data)) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Buku berhasil diperbarui.'];
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Buku gagal diperbarui atau tidak ada perubahan.'];
            }
            header('Location: ' . BASEURL . '/admin/buku');
            exit;
        }
    }

    public function hapus_buku($id) {
        if ($this->model('Buku_model')->deleteBuku($id)) {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Buku berhasil dihapus.'];
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Buku gagal dihapus.'];
        }
        header('Location: ' . BASEURL . '/admin/buku');
        exit;
    }

    // ==========================================
    // MANAJEMEN BERITA
    // ==========================================

    public function berita() {
        $data['title'] = 'Manajemen Berita - Admin';
        $beritaModel = $this->model('Berita_model');
        $data['berita'] = $beritaModel->getAllBerita();
        
        // Fetch categories for Berita
        $data['kategori'] = $this->model('Kategori_model')->getCategoriesByType('Berita');

        $this->view('templates/admin_header', $data);
        $this->view('admin/berita', $data);
        $this->view('templates/admin_footer');
    }

    public function tambah_berita() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'judul' => $_POST['judul'],
                'kategori' => $_POST['kategori'],
                'penulis' => $_POST['penulis'],
                'konten' => $_POST['konten'],
                'gambar' => ''
            ];

            // Handle file upload
            if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
                $target_dir = "public/uploads/";
                $file_name = time() . '_' . basename($_FILES["gambar"]["name"]);
                $target_file = $target_dir . $file_name;
                
                if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
                    $data['gambar'] = BASEURL . '/' . $target_file;
                }
            } else {
                $data['gambar'] = BASEURL . '/public/uploads/default_berita.png';
            }

            if ($this->model('Berita_model')->tambahBerita($data)) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Berita berhasil ditambahkan.'];
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Berita gagal ditambahkan.'];
            }
            header('Location: ' . BASEURL . '/admin/berita');
            exit;
        }
    }

    public function hapus_berita($id) {
        if ($this->model('Berita_model')->hapusBerita($id)) {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Berita berhasil dihapus.'];
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Berita gagal dihapus.'];
        }
        header('Location: ' . BASEURL . '/admin/berita');
        exit;
    }

    public function ubah_berita() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'id' => $_POST['id'],
                'judul' => $_POST['judul'],
                'kategori' => $_POST['kategori'],
                'penulis' => $_POST['penulis'],
                'konten' => $_POST['konten'],
                'gambar' => '' // Default empty
            ];

            // Handle file upload if new image provided
            if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
                $target_dir = "public/uploads/";
                $file_name = time() . '_' . basename($_FILES["gambar"]["name"]);
                $target_file = $target_dir . $file_name;
                
                if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
                    $data['gambar'] = BASEURL . '/' . $target_file;
                }
            }

            if ($this->model('Berita_model')->ubahBerita($data)) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Berita berhasil diubah.'];
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Tidak ada perubahan atau berita gagal diubah.'];
            }
            header('Location: ' . BASEURL . '/admin/berita');
            exit;
        }
    }

    // ==========================================
    // MANAJEMEN PENGGUNA
    // ==========================================

    public function pengguna() {
        $data['title'] = 'Manajemen Pengguna - Admin';
        $userModel = $this->model('User_model');
        $data['pengguna'] = $userModel->getAllUsers();

        $this->view('templates/admin_header', $data);
        $this->view('admin/pengguna', $data);
        $this->view('templates/admin_footer');
    }

    public function tambah_pengguna() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'nama' => $_POST['nama'],
                'email' => $_POST['email'],
                'password' => $_POST['password'],
                'role' => $_POST['role']
            ];

            if ($this->model('User_model')->tambahUser($data)) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Pengguna berhasil ditambahkan.'];
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal menambahkan pengguna. Pastikan email belum terdaftar.'];
            }
            header('Location: ' . BASEURL . '/admin/pengguna');
            exit;
        }
    }

    public function ubah_pengguna() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'id' => $_POST['id'],
                'nama' => $_POST['nama'],
                'email' => $_POST['email'],
                'role' => $_POST['role'],
                'password' => $_POST['password'] // Optional
            ];

            if ($this->model('User_model')->ubahUser($data)) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Pengguna berhasil diperbarui.'];
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Tidak ada perubahan yang dilakukan pada profil pengguna.'];
            }
            header('Location: ' . BASEURL . '/admin/pengguna');
            exit;
        }
    }

    public function hapus_pengguna($id) {
        // Prevent admin from deleting themselves
        if ($id == $_SESSION['user_id']) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Anda tidak dapat menghapus akun Anda sendiri.'];
            header('Location: ' . BASEURL . '/admin/pengguna');
            exit;
        }

        if ($this->model('User_model')->hapusUser($id)) {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Pengguna berhasil dihapus.'];
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal menghapus pengguna.'];
        }
        header('Location: ' . BASEURL . '/admin/pengguna');
        exit;
    }

    // ==========================================
    // MANAJEMEN EDITORIAL / MANUSKRIP
    // ==========================================

    public function editorial() {
        $data['title'] = 'Manajemen Editorial - Admin';
        $manuskripModel = $this->model('Manuskrip_model');
        $reviewModel = $this->model('ManuskripReview_model');

        $manuskrips = $manuskripModel->getAllManuskrip();
        
        // Fetch categories for Manuskrip
        $data['kategori'] = $this->model('Kategori_model')->getCategoriesByType('Manuskrip');
        
        // Embed reviews into each manuscript for easy display
        foreach ($manuskrips as &$m) {
            $m['reviews'] = $reviewModel->getReviewsByManuscriptId($m['id']);
        }
        $data['manuskrip'] = $manuskrips;
        
        // Fetch users with reviewer role
        $this->model('User_model');
        $userModel = new User_model();
        // Assume getReviewers method is in User_model or we can just get all and filter
        $data['reviewers'] = $userModel->getUsersByRole('reviewer');

        $this->view('templates/admin_header', $data);
        $this->view('admin/editorial', $data);
        $this->view('templates/admin_footer');
    }
    
    public function assign_reviewer() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $manuscriptId = $_POST['manuscript_id'];
            $reviewerId = $_POST['reviewer_id'];
            
            $this->model('User_model');
            $user = new User_model();
            $reviewerData = $user->getUserById($reviewerId);
            
            if ($reviewerData) {
                $reviewModel = $this->model('ManuskripReview_model');
                $manuskripModel = $this->model('Manuskrip_model');
                
                if ($reviewModel->assignReviewer($manuscriptId, $reviewerId, $reviewerData['nama'])) {
                    // Update main table
                    $manuskripModel->assignReviewer($manuscriptId, $reviewerId);
                    
                    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Reviewer berhasil ditugaskan.'];
                } else {
                    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal menugaskan reviewer.'];
                }
            }
            header('Location: ' . BASEURL . '/admin/editorial');
            exit;
        }
    }

    public function update_status_manuskrip() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $status = $_POST['status'];
            $notes = trim($_POST['editor_notes']);
            
            if ($this->model('Manuskrip_model')->updateStatus($id, $status, $notes)) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Status manuskrip berhasil diperbarui.'];
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal memperbarui status manuskrip.'];
            }
            header('Location: ' . BASEURL . '/admin/editorial');
            exit;
        }
    }

    public function tambah_manuskrip() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'user_id' => $_SESSION['user_id'],
                'judul' => $_POST['judul'],
                'nama_penulis' => $_POST['nama_penulis'],
                'email' => $_POST['email'],
                'telepon' => $_POST['telepon'],
                'kategori' => $_POST['kategori'],
                'abstrak' => $_POST['abstrak'],
                'file_naskah' => ''
            ];

            if (isset($_FILES['file_naskah']) && $_FILES['file_naskah']['error'] == 0) {
                $target_dir = __DIR__ . '/../../public/uploads/';
                $fileExtension = strtolower(pathinfo($_FILES["file_naskah"]["name"], PATHINFO_EXTENSION));
                
                if (in_array($fileExtension, ['doc', 'docx', 'pdf'])) {
                    $newFileName = md5(time() . $_FILES["file_naskah"]["name"]) . '.' . $fileExtension;
                    if (move_uploaded_file($_FILES["file_naskah"]["tmp_name"], $target_dir . $newFileName)) {
                        $data['file_naskah'] = $newFileName;
                    }
                }
            }

            if ($data['file_naskah'] && $this->model('Manuskrip_model')->insert($data)) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Manuskrip baru berhasil ditambahkan.'];
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal menambahkan manuskrip. Pastikan file valid diunggah.'];
            }
            header('Location: ' . BASEURL . '/admin/editorial');
            exit;
        }
    }

    public function ubah_manuskrip() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'id' => $_POST['id'],
                'judul' => $_POST['judul'],
                'nama_penulis' => $_POST['nama_penulis'],
                'email' => $_POST['email'],
                'telepon' => $_POST['telepon'],
                'kategori' => $_POST['kategori'],
                'abstrak' => $_POST['abstrak'],
                'file_naskah' => ''
            ];

            if (isset($_FILES['file_naskah']) && $_FILES['file_naskah']['error'] == 0) {
                $target_dir = __DIR__ . '/../../public/uploads/';
                $fileExtension = strtolower(pathinfo($_FILES["file_naskah"]["name"], PATHINFO_EXTENSION));
                
                if (in_array($fileExtension, ['doc', 'docx', 'pdf'])) {
                    $newFileName = md5(time() . $_FILES["file_naskah"]["name"]) . '.' . $fileExtension;
                    if (move_uploaded_file($_FILES["file_naskah"]["tmp_name"], $target_dir . $newFileName)) {
                        $data['file_naskah'] = $newFileName;
                    }
                }
            }

            if ($this->model('Manuskrip_model')->updateManuskrip($data)) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Informasi manuskrip berhasil diperbarui.'];
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Tidak ada perubahan atau gagal memperbarui.'];
            }
            header('Location: ' . BASEURL . '/admin/editorial');
            exit;
        }
    }
    public function detail_manuskrip($id) {
        $data['title'] = 'Detail Naskah - Admin';
        $manuskripModel = $this->model('Manuskrip_model');
        $data['manuskrip'] = $manuskripModel->getManuskripWithReviewer($id);
        
        if (!$data['manuskrip']) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Naskah tidak ditemukan.'];
            header('Location: ' . BASEURL . '/admin/editorial');
            exit;
        }

        $this->view('templates/admin_header', $data);
        $this->view('admin/detail_manuskrip', $data);
        $this->view('templates/admin_footer');
    }

    public function simpan_catatan_admin() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $manuskrip_id = $_POST['manuskrip_id'];
            $catatan = $_POST['catatan_admin'];
            
            $db = new Database();
            $db->query("UPDATE manuscripts SET catatan_admin = :catatan WHERE id = :id");
            $db->bind(':catatan', $catatan);
            $db->bind(':id', $manuskrip_id);
            $db->execute();
            
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Catatan editorial disimpan.'];
            header('Location: ' . BASEURL . '/admin/detail_manuskrip/' . $manuskrip_id);
            exit;
        }
    }

    public function hapus_manuskrip($id) {
        if ($this->model('Manuskrip_model')->deleteManuskrip($id)) {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Manuskrip berhasil dihapus.'];
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal menghapus manuskrip.'];
        }
        header('Location: ' . BASEURL . '/admin/editorial');
        exit;
    }

    // ==========================================
    // MANAJEMEN PESANAN (ORDER MANAGEMENT)
    // ==========================================

    public function pesanan() {
        $data['title'] = 'Manajemen Pesanan - Admin';
        $data['pesanan'] = $this->model('Pesanan_model')->getAllOrders();
        
        $this->view('templates/admin_header', $data);
        $this->view('admin/pesanan', $data);
        $this->view('templates/admin_footer');
    }

    public function detail_pesanan($id) {
        $order = $this->model('Pesanan_model')->getOrderById($id);
        if ($order) {
            echo json_encode(['status' => 'success', 'data' => $order]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Order not found']);
        }
    }

    public function update_pesanan() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $status_pembayaran = $_POST['status_pembayaran'];
            $status_pesanan = $_POST['status_pesanan'];
            $resi_pengiriman = isset($_POST['resi_pengiriman']) ? $_POST['resi_pengiriman'] : null;
            
            if ($this->model('Pesanan_model')->updateOrderStatus($id, $status_pembayaran, $status_pesanan, $resi_pengiriman)) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Status pesanan berhasil diperbarui.'];
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal memperbarui status pesanan.'];
            }
            header('Location: ' . BASEURL . '/admin/pesanan');
            exit;
        }
    }

    public function hapus_pesanan($id) {
        if ($this->model('Pesanan_model')->deleteOrder($id)) {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Pesanan berhasil dihapus beserta detailnya.'];
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal menghapus pesanan.'];
        }
        header('Location: ' . BASEURL . '/admin/pesanan');
        exit;
    }

    // ==========================================
    // MANAJEMEN KATEGORI
    // ==========================================

    public function kategori() {
        $data['title'] = 'Manajemen Kategori - Admin';
        $data['kategori'] = $this->model('Kategori_model')->getAllCategories();
        
        $this->view('templates/admin_header', $data);
        $this->view('admin/kategori', $data);
        $this->view('templates/admin_footer');
    }

    public function tambah_kategori() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'nama_kategori' => $_POST['nama_kategori'],
                'jenis' => $_POST['jenis']
            ];
            
            if ($this->model('Kategori_model')->insert($data)) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Kategori berhasil ditambahkan.'];
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal menambahkan kategori.'];
            }
            header('Location: ' . BASEURL . '/admin/kategori');
            exit;
        }
    }

    public function ubah_kategori() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'id' => $_POST['id'],
                'nama_kategori' => $_POST['nama_kategori'],
                'jenis' => $_POST['jenis']
            ];
            
            if ($this->model('Kategori_model')->update($data)) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Kategori berhasil diperbarui.'];
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal memperbarui kategori.'];
            }
            header('Location: ' . BASEURL . '/admin/kategori');
            exit;
        }
    }

    public function hapus_kategori($id) {
        if ($this->model('Kategori_model')->delete($id)) {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Kategori berhasil dihapus.'];
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal menghapus kategori.'];
        }
        header('Location: ' . BASEURL . '/admin/kategori');
        exit;
    }

    // ==========================================
    // PENGATURAN SISTEM
    // ==========================================

    public function pengaturan() {
        $data['title'] = 'Pengaturan Sistem - Admin';
        $data['settings'] = $this->model('Setting_model')->getAllSettings();
        
        $this->view('templates/admin_header', $data);
        $this->view('admin/pengaturan', $data);
        $this->view('templates/admin_footer');
    }

    public function update_pengaturan() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'site_title' => $_POST['site_title'],
                'contact_email' => $_POST['contact_email'],
                'contact_phone' => $_POST['contact_phone'],
                'address' => $_POST['address'],
                'facebook_url' => $_POST['facebook_url'],
                'instagram_url' => $_POST['instagram_url'],
                'about_text' => $_POST['about_text']
            ];
            
            if ($this->model('Setting_model')->updateSettings($data)) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Pengaturan sistem berhasil diperbarui.'];
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal memperbarui pengaturan sistem.'];
            }
            header('Location: ' . BASEURL . '/admin/pengaturan');
            exit;
        }
    }

    // ==========================================
    // MANAJEMEN BANNER
    // ==========================================

    public function banner() {
        $data['title'] = 'Manajemen Banner - Admin';
        $data['banners'] = $this->model('Banner_model')->getAllBanners();
        
        $this->view('templates/admin_header', $data);
        $this->view('admin/banner', $data);
        $this->view('templates/admin_footer');
    }

    public function tambah_banner() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = $_POST;
            $data['is_active'] = isset($_POST['is_active']) ? 1 : 0;
            
            if ($data['image_type'] == 'image') {
                if (isset($_FILES['image_content']) && $_FILES['image_content']['error'] == 0) {
                    $target_dir = "public/uploads/";
                    $file_ext = strtolower(pathinfo($_FILES['image_content']['name'], PATHINFO_EXTENSION));
                    $new_filename = uniqid('banner_') . '.' . $file_ext;
                    $target_file = $target_dir . $new_filename;
                    
                    if (move_uploaded_file($_FILES['image_content']['tmp_name'], $target_file)) {
                        $data['image_content'] = $new_filename;
                    }
                }
            }
            
            if ($this->model('Banner_model')->insertBanner($data) > 0) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Banner berhasil ditambahkan.'];
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal menambahkan banner.'];
            }
            header('Location: ' . BASEURL . '/admin/banner');
            exit;
        }
    }

    public function ubah_banner() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = $_POST;
            $data['is_active'] = isset($_POST['is_active']) ? 1 : 0;
            
            $bannerLama = $this->model('Banner_model')->getBannerById($data['id']);
            $data['image_content'] = $bannerLama['image_content'];
            $data['image_type'] = isset($_POST['image_type']) ? $_POST['image_type'] : $bannerLama['image_type'];
            
            if ($data['image_type'] == 'image') {
                if (isset($_FILES['image_content']) && $_FILES['image_content']['error'] == 0) {
                    $target_dir = "public/uploads/";
                    $file_ext = strtolower(pathinfo($_FILES['image_content']['name'], PATHINFO_EXTENSION));
                    $new_filename = uniqid('banner_') . '.' . $file_ext;
                    $target_file = $target_dir . $new_filename;
                    
                    if (move_uploaded_file($_FILES['image_content']['tmp_name'], $target_file)) {
                        $data['image_content'] = $new_filename;
                    }
                }
            } elseif ($data['image_type'] == 'icon' && isset($_POST['icon_content']) && !empty($_POST['icon_content'])) {
                $data['image_content'] = $_POST['icon_content'];
            }

            if ($this->model('Banner_model')->updateBanner($data) > 0) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Banner berhasil diperbarui.'];
            } else {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Tidak ada data yang diubah.'];
            }
            header('Location: ' . BASEURL . '/admin/banner');
            exit;
        }
    }

    public function hapus_banner($id) {
        if ($this->model('Banner_model')->deleteBanner($id) > 0) {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Banner berhasil dihapus.'];
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal menghapus banner.'];
        }
        header('Location: ' . BASEURL . '/admin/banner');
        exit;
    }

    // ==========================================
    // LAPORAN PENJUALAN
    // ==========================================
    
    public function laporan() {
        $data['title'] = 'Laporan Penjualan - Admin';
        
        // Default: Last 30 days
        $defaultStartDate = date('Y-m-d', strtotime('-30 days'));
        $defaultEndDate = date('Y-m-d');
        
        $data['start_date'] = isset($_GET['start_date']) && !empty($_GET['start_date']) ? $_GET['start_date'] : $defaultStartDate;
        $data['end_date'] = isset($_GET['end_date']) && !empty($_GET['end_date']) ? $_GET['end_date'] : $defaultEndDate;
        
        $pesananModel = $this->model('Pesanan_model');
        $data['laporan'] = $pesananModel->getLaporanPenjualan($data['start_date'], $data['end_date']);
        $data['statistik'] = $pesananModel->getStatistikLaporan($data['start_date'], $data['end_date']);
        
        $this->view('templates/admin_header', $data);
        $this->view('admin/laporan', $data);
        $this->view('templates/admin_footer');
    }

    public function laporan_csv() {
        $startDate = isset($_GET['start_date']) && !empty($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-30 days'));
        $endDate = isset($_GET['end_date']) && !empty($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
        
        $pesananModel = $this->model('Pesanan_model');
        $laporan = $pesananModel->getLaporanPenjualan($startDate, $endDate);
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=Laporan_Penjualan_' . $startDate . '_sd_' . $endDate . '.csv');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['No. Pesanan', 'Tanggal', 'Nama Pembeli', 'Metode Pembayaran', 'Total (Rp)']);
        
        foreach ($laporan as $row) {
            fputcsv($output, [
                $row['invoice'] ?? $row['id'],
                $row['created_at'],
                $row['pembeli'] ?? 'Tamu/Dihapus',
                $row['metode_pembayaran'],
                $row['total']
            ]);
        }
        fclose($output);
        exit;
    }

    // ==========================================
    // LAPORAN MANUSKRIP
    // ==========================================
    
    public function laporan_manuskrip() {
        $data['title'] = 'Laporan Manuskrip - Admin';
        
        $defaultStartDate = date('Y-m-d', strtotime('-90 days'));
        $defaultEndDate = date('Y-m-d');
        
        $data['start_date'] = isset($_GET['start_date']) && !empty($_GET['start_date']) ? $_GET['start_date'] : $defaultStartDate;
        $data['end_date'] = isset($_GET['end_date']) && !empty($_GET['end_date']) ? $_GET['end_date'] : $defaultEndDate;
        
        $manuskripModel = $this->model('Manuskrip_model');
        $data['laporan'] = $manuskripModel->getLaporanManuskrip($data['start_date'], $data['end_date']);
        
        // CSV Export logic
        if (isset($_GET['export']) && $_GET['export'] == 'csv') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename=Laporan_Manuskrip_' . $data['start_date'] . '_sd_' . $data['end_date'] . '.csv');
            
            $output = fopen('php://output', 'w');
            fputcsv($output, ['ID', 'Tanggal Masuk', 'Judul', 'Penulis', 'Kategori', 'Status Terakhir']);
            
            foreach ($data['laporan'] as $row) {
                fputcsv($output, [
                    $row['id'],
                    $row['created_at'],
                    $row['judul'],
                    $row['nama_penulis'],
                    $row['kategori'],
                    $row['status']
                ]);
            }
            fclose($output);
            exit;
        }

        $this->view('templates/admin_header', $data);
        $this->view('admin/laporan_manuskrip', $data);
        $this->view('templates/admin_footer');
    }

    // ==========================================
    // MANAJEMEN VOUCHER
    // ==========================================

    public function voucher() {
        $data['title'] = 'Manajemen Voucher - Admin';
        $data['vouchers'] = $this->model('Voucher_model')->getAllVouchers();
        
        $this->view('templates/admin_header', $data);
        $this->view('admin/voucher', $data);
        $this->view('templates/admin_footer');
    }

    public function tambah_voucher() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = $_POST;
            $data['is_active'] = isset($_POST['is_active']) ? 1 : 0;
            
            // Validate code doesn't exist
            $existing = $this->model('Voucher_model')->getVoucherByCode($data['code']);
            if ($existing) {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Kode voucher sudah digunakan. Silakan pilih kode lain.'];
            } else {
                if ($this->model('Voucher_model')->insertVoucher($data) > 0) {
                    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Voucher berhasil ditambahkan.'];
                } else {
                    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal menambahkan voucher.'];
                }
            }
            header('Location: ' . BASEURL . '/admin/voucher');
            exit;
        }
    }

    public function ubah_voucher() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = $_POST;
            $data['is_active'] = isset($_POST['is_active']) ? 1 : 0;
            
            // Validate if code changed and exists
            $existing = $this->model('Voucher_model')->getVoucherByCode($data['code']);
            if ($existing && $existing['id'] != $data['id']) {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Kode voucher sudah digunakan oleh voucher lain.'];
            } else {
                if ($this->model('Voucher_model')->updateVoucher($data) > 0) {
                    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Voucher berhasil diperbarui.'];
                } else {
                    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Tidak ada perubahan data voucher.'];
                }
            }
            header('Location: ' . BASEURL . '/admin/voucher');
            exit;
        }
    }

    public function hapus_voucher($id) {
        if ($this->model('Voucher_model')->deleteVoucher($id) > 0) {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Voucher berhasil dihapus.'];
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal menghapus voucher.'];
        }
        header('Location: ' . BASEURL . '/admin/voucher');
        exit;
    }

    // ==========================================
    // MANAJEMEN EKSPEDISI & PEMBAYARAN
    // ==========================================

    public function ekspedisi_pembayaran() {
        $data['title'] = 'Ekspedisi & Pembayaran - Admin';
        $data['shipping'] = $this->model('Shipping_model')->getAllShipping();
        $data['payment'] = $this->model('Payment_model')->getAllPayments();
        
        $this->view('templates/admin_header', $data);
        $this->view('admin/ekspedisi_pembayaran', $data);
        $this->view('templates/admin_footer');
    }

    // Shipping CRUD
    public function tambah_shipping() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->model('Shipping_model')->insertShipping($_POST) > 0) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Ekspedisi berhasil ditambahkan.'];
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal menambahkan ekspedisi.'];
            }
            header('Location: ' . BASEURL . '/admin/ekspedisi_pembayaran');
            exit;
        }
    }

    public function ubah_shipping() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->model('Shipping_model')->updateShipping($_POST) > 0) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Ekspedisi berhasil diperbarui.'];
            } else {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Tidak ada perubahan pada data ekspedisi.'];
            }
            header('Location: ' . BASEURL . '/admin/ekspedisi_pembayaran');
            exit;
        }
    }

    public function hapus_shipping($id) {
        if ($this->model('Shipping_model')->deleteShipping($id) > 0) {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Ekspedisi berhasil dihapus.'];
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal menghapus ekspedisi.'];
        }
        header('Location: ' . BASEURL . '/admin/ekspedisi_pembayaran');
        exit;
    }

    // Payment CRUD
    public function tambah_payment() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->model('Payment_model')->insertPayment($_POST) > 0) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Metode pembayaran berhasil ditambahkan.'];
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal menambahkan metode pembayaran.'];
            }
            header('Location: ' . BASEURL . '/admin/ekspedisi_pembayaran');
            exit;
        }
    }

    public function ubah_payment() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->model('Payment_model')->updatePayment($_POST) > 0) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Metode pembayaran berhasil diperbarui.'];
            } else {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Tidak ada perubahan pada metode pembayaran.'];
            }
            header('Location: ' . BASEURL . '/admin/ekspedisi_pembayaran');
            exit;
        }
    }

    public function hapus_payment($id) {
        if ($this->model('Payment_model')->deletePayment($id) > 0) {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Metode pembayaran berhasil dihapus.'];
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal menghapus metode pembayaran.'];
        }
        header('Location: ' . BASEURL . '/admin/ekspedisi_pembayaran');
        exit;
    }

    // ==========================================
    // KOTAK MASUK (CONTACT MESSAGES)
    // ==========================================
    public function pesan() {
        $data['title'] = 'Kotak Masuk - Admin';
        $msgModel = $this->model('Message_model');
        $data['messages'] = $msgModel->getAllMessages();
        
        $this->view('templates/admin_header', $data);
        $this->view('admin/pesan', $data);
        $this->view('templates/admin_footer');
    }

    public function baca_pesan($id) {
        $this->model('Message_model')->markAsRead($id);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Pesan ditandai sudah dibaca.'];
        header('Location: ' . BASEURL . '/admin/pesan');
        exit;
    }

    public function hapus_pesan($id) {
        if ($this->model('Message_model')->deleteMessage($id) > 0) {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Pesan berhasil dihapus.'];
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal menghapus pesan.'];
        }
        header('Location: ' . BASEURL . '/admin/pesan');
        exit;
    }

    // ==========================================
    // MANAJEMEN LIVE EVENTS
    // ==========================================
    public function live() {
        $data['title'] = 'Manajemen Live Events - Admin';
        require_once 'app/models/Event_model.php';
        $eventModel = new Event_model();
        $data['events'] = $eventModel->getAllEvents();
        
        $bukuModel = $this->model('Buku_model');
        $data['books'] = $bukuModel->getAllBuku();
        
        $this->view('templates/admin_header', $data);
        $this->view('admin/live', $data);
        $this->view('templates/admin_footer');
    }

    public function tambah_live() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $db = new Database();
            $query = "INSERT INTO events (judul, deskripsi, tipe_event, tanggal_mulai, waktu_mulai, status, video_url, related_book_id) 
                      VALUES (:judul, :deskripsi, :tipe_event, :tanggal_mulai, :waktu_mulai, :status, :video_url, :related_book_id)";
            $db->query($query);
            $db->bind(':judul', $_POST['judul']);
            $db->bind(':deskripsi', $_POST['deskripsi']);
            $db->bind(':tipe_event', $_POST['tipe_event']);
            $db->bind(':tanggal_mulai', $_POST['tanggal_mulai']);
            $db->bind(':waktu_mulai', $_POST['waktu_mulai']);
            $db->bind(':status', $_POST['status']);
            $db->bind(':video_url', $_POST['video_url']);
            $db->bind(':related_book_id', !empty($_POST['related_book_id']) ? $_POST['related_book_id'] : null);
            
            if ($db->execute()) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Acara Live berhasil ditambahkan.'];
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal menambahkan acara.'];
            }
            header('Location: ' . BASEURL . '/admin/live');
            exit;
        }
    }

    public function hapus_live($id) {
        $db = new Database();
        $db->query("DELETE FROM events WHERE id = :id");
        $db->bind(':id', $id);
        
        if ($db->execute()) {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Acara berhasil dihapus.'];
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal menghapus acara.'];
        }
        header('Location: ' . BASEURL . '/admin/live');
        exit;
    }
}
