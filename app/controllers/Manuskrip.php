<?php
class Manuskrip extends Controller {
    public function index() {
        $data['title'] = 'Kirim Manuskrip - Ma Chung Press';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
            $email = isset($_POST['email']) ? trim($_POST['email']) : '';
            $telepon = isset($_POST['telepon']) ? trim($_POST['telepon']) : '';
            $judul = isset($_POST['judul']) ? trim($_POST['judul']) : '';
            $kategori = isset($_POST['kategori']) ? trim($_POST['kategori']) : '';
            $abstrak = isset($_POST['abstrak']) ? trim($_POST['abstrak']) : '';
            
            $fileUploaded = '';
            
            if (isset($_FILES['naskah']) && $_FILES['naskah']['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES['naskah']['tmp_name'];
                $fileName = $_FILES['naskah']['name'];
                $fileSize = $_FILES['naskah']['size'];
                $fileType = $_FILES['naskah']['type'];
                $fileNameCmps = explode(".", $fileName);
                $fileExtension = strtolower(end($fileNameCmps));
                
                // Allow doc, docx, pdf
                $allowedExtensions = ['doc', 'docx', 'pdf'];
                if (in_array($fileExtension, $allowedExtensions)) {
                    $uploadFileDir = __DIR__ . '/../../public/uploads/';
                    if (!is_dir($uploadFileDir)) {
                        mkdir($uploadFileDir, 0755, true);
                    }
                    
                    $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                    $dest_path = $uploadFileDir . $newFileName;
                    
                    if (move_uploaded_file($fileTmpPath, $dest_path)) {
                        $fileUploaded = $newFileName;
                    }
                }
            }

            if ($nama && $email && $judul && $fileUploaded) {
                $manuskripModel = $this->model('Manuskrip_model');
                $insertData = [
                    'user_id' => isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null,
                    'judul' => $judul,
                    'nama_penulis' => $nama,
                    'email' => $email,
                    'telepon' => $telepon,
                    'kategori' => $kategori,
                    'abstrak' => $abstrak,
                    'file_naskah' => $fileUploaded
                ];

                if ($manuskripModel->insert($insertData)) {
                    $_SESSION['flash'] = [
                        'type' => 'success',
                        'message' => 'Manuskrip Anda berhasil dikirim! Tim editor kami akan segera meninjau pengajuan Anda.'
                    ];
                } else {
                    $_SESSION['flash'] = [
                        'type' => 'error',
                        'message' => 'Gagal menyimpan data pengajuan manuskrip.'
                    ];
                }
            } else {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Mohon isi semua data formulir dengan lengkap dan unggah berkas naskah Anda.'
                ];
            }
            
            header('Location: ' . BASEURL . '/manuskrip');
            exit;
        }

        $this->view('templates/header', $data);
        $this->view('manuskrip/index', $data);
        $this->view('templates/footer', $data);
    }

    public function detail($id = null) {
        header('Content-Type: application/json');
        if (!isset($_SESSION['user_id']) || !$id) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized or missing ID']);
            exit;
        }

        $mModel = $this->model('Manuskrip_model');
        $mrModel = $this->model('ManuskripReview_model');

        $manuscript = $mModel->getManuskripById($id);
        if (!$manuscript) {
            echo json_encode(['status' => 'error', 'message' => 'Manuscript not found']);
            exit;
        }

        $reviews = $mrModel->getReviewsByManuscriptId($id);
        echo json_encode([
            'status' => 'success',
            'data' => $manuscript,
            'reviews' => $reviews
        ]);
        exit;
    }

    public function tambah_review() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
            $mrModel = $this->model('ManuskripReview_model');
            $mModel = $this->model('Manuskrip_model');

            $manuscriptId = $_POST['manuscript_id'];
            $reviewData = [
                'manuscript_id' => $manuscriptId,
                'reviewer_nama' => trim($_POST['reviewer_nama']),
                'catatan' => trim($_POST['catatan']),
                'rekomendasi' => trim($_POST['rekomendasi']),
                'rating' => (int)$_POST['rating']
            ];

            if ($mrModel->addReview($reviewData)) {
                $newStatus = 'Dalam Review';
                if ($reviewData['rekomendasi'] === 'Revisi') {
                    $newStatus = 'Perlu Revisi';
                }
                $mModel->updateStatus($manuscriptId, $newStatus, 'Review baru ditambahkan oleh ' . $reviewData['reviewer_nama']);

                $_SESSION['flash'] = [
                    'type' => 'success',
                    'message' => 'Simulasi reviewer berhasil ditambahkan!'
                ];
            } else {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Gagal menambahkan simulasi reviewer.'
                ];
            }
        }
        header('Location: ' . BASEURL . '/user/profil');
        exit;
    }

    public function update_editor() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
            $mModel = $this->model('Manuskrip_model');
            $id = $_POST['manuscript_id'];
            $status = $_POST['status'];
            $notes = trim($_POST['editor_notes']);

            if ($mModel->updateStatus($id, $status, $notes)) {
                $_SESSION['flash'] = [
                    'type' => 'success',
                    'message' => 'Status editor manuskrip berhasil diperbarui!'
                ];
            } else {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Gagal memperbarui status editor.'
                ];
            }
        }
        header('Location: ' . BASEURL . '/user/profil');
        exit;
    }

    public function unggah_revisi() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id']) && isset($_FILES['file_revisi'])) {
            $mModel = $this->model('Manuskrip_model');
            $id = $_POST['manuscript_id'];
            
            $fileUploaded = '';
            if ($_FILES['file_revisi']['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES['file_revisi']['tmp_name'];
                $fileName = $_FILES['file_revisi']['name'];
                $fileNameCmps = explode(".", $fileName);
                $fileExtension = strtolower(end($fileNameCmps));
                
                $allowedExtensions = ['doc', 'docx', 'pdf'];
                if (in_array($fileExtension, $allowedExtensions)) {
                    $uploadFileDir = __DIR__ . '/../../public/uploads/';
                    if (!is_dir($uploadFileDir)) {
                        mkdir($uploadFileDir, 0755, true);
                    }
                    $newFileName = 'revisi_' . md5(time() . $fileName) . '.' . $fileExtension;
                    $dest_path = $uploadFileDir . $newFileName;
                    
                    if (move_uploaded_file($fileTmpPath, $dest_path)) {
                        $fileUploaded = $newFileName;
                    }
                }
            }

            if ($fileUploaded) {
                if ($mModel->uploadRevision($id, $fileUploaded)) {
                    $_SESSION['flash'] = [
                        'type' => 'success',
                        'message' => 'File revisi naskah Anda berhasil diunggah! Status kembali Dalam Review.'
                    ];
                } else {
                    $_SESSION['flash'] = [
                        'type' => 'error',
                        'message' => 'Gagal memperbarui data file revisi di database.'
                    ];
                }
            } else {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Mohon unggah file naskah revisi dengan format DOC, DOCX, atau PDF.'
                ];
            }
        }
        header('Location: ' . BASEURL . '/user/profil');
        exit;
    }
}
