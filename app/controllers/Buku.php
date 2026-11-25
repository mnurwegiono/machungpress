<?php
class Buku extends Controller {
    public function index() {
        $data['title'] = 'Katalog Buku - Ma Chung Press';
        
        $bukuModel = $this->model('Buku_model');
        
        $search = isset($_GET['search']) ? trim($_GET['search']) : null;
        $category = isset($_GET['category']) ? trim($_GET['category']) : null;
        $sort = isset($_GET['sort']) ? trim($_GET['sort']) : null;
        $min_price = isset($_GET['min_price']) && is_numeric($_GET['min_price']) ? $_GET['min_price'] : null;
        $max_price = isset($_GET['max_price']) && is_numeric($_GET['max_price']) ? $_GET['max_price'] : null;
        
        $limit = 12; // 12 books per page
        $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($page < 1) $page = 1;
        $offset = ($page - 1) * $limit;
        
        $data['buku'] = $bukuModel->getAllBuku($search, $category, $sort, $min_price, $max_price, $limit, $offset);
        $totalBuku = $bukuModel->getTotalBuku($search, $category, $min_price, $max_price);
        $data['total_buku'] = $totalBuku;
        $data['total_pages'] = ceil($totalBuku / $limit);
        $data['current_page'] = $page;
        
        $data['kategori'] = $bukuModel->getCategories();
        $data['active_category'] = $category ? $category : 'Semua Kategori';
        $data['active_sort'] = $sort ? $sort : 'terbaru';
        $data['min_price'] = $min_price;
        $data['max_price'] = $max_price;
        $data['search'] = $search;
        
        $this->view('templates/header', $data);
        $this->view('buku/index', $data);
        $this->view('templates/footer', $data);
    }

    public function ebook() {
        $data['title'] = 'Koleksi E-Book - Ma Chung Press';
        
        $bukuModel = $this->model('Buku_model');
        
        $search = isset($_GET['search']) ? trim($_GET['search']) : null;
        $category = isset($_GET['category']) ? trim($_GET['category']) : null;
        $sort = isset($_GET['sort']) ? trim($_GET['sort']) : null;
        $min_price = isset($_GET['min_price']) && is_numeric($_GET['min_price']) ? $_GET['min_price'] : null;
        $max_price = isset($_GET['max_price']) && is_numeric($_GET['max_price']) ? $_GET['max_price'] : null;
        
        $limit = 12; // 12 books per page
        $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($page < 1) $page = 1;
        $offset = ($page - 1) * $limit;
        
        // Pass $is_ebook = true
        $data['buku'] = $bukuModel->getAllBuku($search, $category, $sort, $min_price, $max_price, $limit, $offset, true);
        $totalBuku = $bukuModel->getTotalBuku($search, $category, $min_price, $max_price, true);
        
        $data['total_buku'] = $totalBuku;
        $data['total_pages'] = ceil($totalBuku / $limit);
        $data['current_page'] = $page;
        
        $data['kategori'] = $bukuModel->getCategories();
        $data['active_category'] = $category ? $category : 'Semua Kategori';
        $data['active_sort'] = $sort ? $sort : 'terbaru';
        $data['min_price'] = $min_price;
        $data['max_price'] = $max_price;
        $data['search'] = $search;
        
        // Use the same view as index but indicate it's ebook mode
        $data['is_ebook_mode'] = true;
        
        $this->view('templates/header', $data);
        $this->view('buku/index', $data);
        $this->view('templates/footer', $data);
    }

    public function detail($id = null) {
        if (!$id) {
            header('Location: ' . BASEURL . '/buku');
            exit;
        }

        $bukuModel = $this->model('Buku_model');
        $buku = $bukuModel->getBukuById($id);

        if (!$buku) {
            header('Location: ' . BASEURL . '/buku');
            exit;
        }

        $data['title'] = $buku['judul'] . ' - Ma Chung Press';
        $data['buku'] = $buku;
        
        // Check if user has purchased this book
        $data['has_purchased'] = false;
        $data['has_received'] = false;
        $data['in_wishlist'] = false;

        if (isset($_SESSION['user_id'])) {
            $pesananModel = $this->model('Pesanan_model');
            $data['has_purchased'] = $pesananModel->hasUserPurchasedBook($_SESSION['user_id'], $id);
            $data['has_received'] = $pesananModel->hasUserReceivedBook($_SESSION['user_id'], $id);
            
            $wishlistModel = $this->model('Wishlist_model');
            $data['in_wishlist'] = $wishlistModel->checkWishlist($_SESSION['user_id'], $id);
        }
        
        $reviewModel = $this->model('Review_model');
        $data['reviews'] = $reviewModel->getReviewsByBook($id);
        $data['avg_rating'] = $reviewModel->getAverageRating($id);

        // Retrieve some related books as recommendation
        $data['rekomendasi'] = $bukuModel->getRelatedBooks($buku['kategori'], $id, 4);

        // SEO Metadata
        $data['meta_desc'] = substr(strip_tags($data['buku']['deskripsi']), 0, 160) . '...';
        $data['meta_image'] = filter_var($data['buku']['gambar'], FILTER_VALIDATE_URL) ? $data['buku']['gambar'] : BASEURL . '/' . $data['buku']['gambar'];
        
        $this->view('templates/header', $data);
        $this->view('buku/detail', $data);
        $this->view('templates/footer', $data);
    }

    public function baca($id = null) {
        if (!$id) {
            header('Location: ' . BASEURL . '/buku');
            exit;
        }

        $bukuModel = $this->model('Buku_model');
        $buku = $bukuModel->getBukuById($id);

        if (!$buku) {
            header('Location: ' . BASEURL . '/buku');
            exit;
        }

        $isPreview = isset($_GET['preview']) && $_GET['preview'] == '1';
        $isOpenAccess = (bool)$buku['is_open_access'];
        $hasPurchased = false;

        if (isset($_SESSION['user_id'])) {
            $pesananModel = $this->model('Pesanan_model');
            $hasPurchased = $pesananModel->hasUserPurchasedBook($_SESSION['user_id'], $id);
        }

        // Authorization: allow if open access, purchased, or preview mode
        if (!$isOpenAccess && !$hasPurchased && !$isPreview) {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Anda harus membeli buku ini terlebih dahulu untuk membaca versi lengkapnya.'
            ];
            header('Location: ' . BASEURL . '/buku/detail/' . $id);
            exit;
        }

        $data['title'] = 'Membaca: ' . $buku['judul'] . ' - Ma Chung Press';
        $data['buku'] = $buku;
        $data['is_preview'] = $isPreview && !$isOpenAccess && !$hasPurchased;
        $data['user_name'] = isset($_SESSION['user_id']) ? (isset($_SESSION['user_nama']) ? $_SESSION['user_nama'] : 'User') : 'Guest';

        // Load user name from DB if needed
        if (isset($_SESSION['user_id'])) {
            $userModel = $this->model('User_model');
            $user = $userModel->getUserById($_SESSION['user_id']);
            $data['user_name'] = $user ? $user['nama'] : 'User';
        }

        // Render E-Reader (full page, no header/footer)
        $this->view('buku/baca', $data);
    }

    public function toggle_wishlist() {
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_id'])) {
            $bookId = (int)$_POST['book_id'];
            $userId = $_SESSION['user_id'];
            
            $wishlistModel = $this->model('Wishlist_model');
            if ($wishlistModel->checkWishlist($userId, $bookId)) {
                $wishlistModel->removeWishlist($userId, $bookId);
                echo json_encode(['status' => 'removed', 'message' => 'Dihapus dari wishlist.']);
            } else {
                $wishlistModel->addWishlist($userId, $bookId);
                echo json_encode(['status' => 'added', 'message' => 'Ditambahkan ke wishlist.']);
            }
            exit;
        }
        
        echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
    }

    public function submit_review() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/user/login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $bookId = (int)$_POST['book_id'];
            $userId = $_SESSION['user_id'];
            
            // Verify if user received the book
            $pesananModel = $this->model('Pesanan_model');
            if (!$pesananModel->hasUserReceivedBook($userId, $bookId)) {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Anda harus menerima buku ini sebelum memberikan ulasan.'];
                header('Location: ' . BASEURL . '/buku/detail/' . $bookId);
                exit;
            }

            $data = [
                'user_id' => $userId,
                'book_id' => $bookId,
                'rating' => (int)$_POST['rating'],
                'comment' => trim($_POST['comment'])
            ];

            if ($this->model('Review_model')->addReview($data)) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Terima kasih, ulasan Anda telah berhasil dikirim!'];
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal mengirim ulasan, silakan coba lagi.'];
            }
            
            header('Location: ' . BASEURL . '/buku/detail/' . $bookId);
            exit;
        }
    }

    public function tambah_keranjang($id = null) {
        if (!$id) {
            header('Location: ' . BASEURL . '/buku');
            exit;
        }

        // Initialize cart array if not exists
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;
        if ($qty < 1) $qty = 1;

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] += $qty;
        } else {
            $_SESSION['cart'][$id] = $qty;
        }

        // Flash message
        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Buku berhasil ditambahkan ke keranjang belanja.'
        ];

        header('Location: ' . BASEURL . '/keranjang');
        exit;
    }
}
