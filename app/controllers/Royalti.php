<?php
class Royalti extends Controller {
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Silakan login untuk mengakses Dasbor Royalti.'
            ];
            header('Location: ' . BASEURL . '/user/login');
            exit;
        }

        $userModel = $this->model('User_model');
        $user = $userModel->getUserById($_SESSION['user_id']);
        
        // Fetch royalty models
        $royaltyModel = $this->model('Royalty_model');
        
        $data['title'] = 'Dasbor Finansial Penulis - Ma Chung Press';
        $data['user'] = $user;
        $data['stats'] = $royaltyModel->getRoyaltyStats($_SESSION['user_id']);
        $data['history'] = $royaltyModel->getRoyaltiesByAuthor($_SESSION['user_id']);
        
        // Cek apakah dia punya buku sama sekali
        $db = new Database();
        $db->query("SELECT id FROM books WHERE author_id = :id LIMIT 1");
        $db->bind(':id', $_SESSION['user_id']);
        $data['is_author'] = $db->single() ? true : false;
        
        $this->view('templates/header', $data);
        $this->view('royalti/index', $data);
        $this->view('templates/footer', $data);
    }
}
