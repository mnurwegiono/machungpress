<?php
class Reviewer extends Controller {
    
    public function __construct() {
        // Protect routes, only reviewer can access
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'reviewer') {
            header('Location: ' . BASEURL . '/user/login');
            exit;
        }
    }

    public function index() {
        $data['title'] = 'Dasbor Reviewer - Ma Chung Press';
        
        $manuskripModel = $this->model('Manuskrip_model');
        $data['manuskrip'] = $manuskripModel->getManuskripByReviewer($_SESSION['user_id']);

        $this->view('templates/header', $data);
        $this->view('reviewer/index', $data);
        $this->view('templates/footer');
    }

    public function detail($id) {
        $data['title'] = 'Review Naskah - Ma Chung Press';
        $manuskripModel = $this->model('Manuskrip_model');
        $data['manuskrip'] = $manuskripModel->getManuskripById($id);

        // Security check: ensure the manuscript belongs to this reviewer
        if (!$data['manuskrip'] || $data['manuskrip']['reviewer_id'] != $_SESSION['user_id']) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Anda tidak memiliki hak akses ke naskah ini.'];
            header('Location: ' . BASEURL . '/reviewer');
            exit;
        }

        $this->view('templates/header', $data);
        $this->view('reviewer/detail', $data);
        $this->view('templates/footer');
    }

    public function update_status() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['manuskrip_id'];
            $status = $_POST['status'];
            $catatan = $_POST['editor_notes'];

            // Security check
            $manuskripModel = $this->model('Manuskrip_model');
            $manuskrip = $manuskripModel->getManuskripById($id);

            if ($manuskrip && $manuskrip['reviewer_id'] == $_SESSION['user_id']) {
                if ($manuskripModel->updateStatus($id, $status, $catatan)) {
                    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Status dan catatan review berhasil disimpan.'];
                } else {
                    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal menyimpan hasil review.'];
                }
            } else {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Akses ditolak.'];
            }
            
            header('Location: ' . BASEURL . '/reviewer/detail/' . $id);
            exit;
        }
    }
}
