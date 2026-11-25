<?php
class Berita extends Controller {
    public function index() {
        $data['title'] = 'Berita & Kegiatan - Ma Chung Press';
        
        $beritaModel = $this->model('Berita_model');
        $data['berita'] = $beritaModel->getAllBerita();
        
        $this->view('templates/header', $data);
        $this->view('berita/index', $data);
        $this->view('templates/footer', $data);
    }

    public function detail($id = null) {
        if (!$id) {
            header('Location: ' . BASEURL . '/berita');
            exit;
        }

        $beritaModel = $this->model('Berita_model');
        $berita = $beritaModel->getBeritaById($id);

        if (!$berita) {
            header('Location: ' . BASEURL . '/berita');
            exit;
        }

        $data['title'] = $berita['judul'] . ' - Ma Chung Press';
        $data['berita'] = $berita;
        $data['rekomendasi'] = $beritaModel->getLatestBerita(3);

        // SEO Metadata
        $data['meta_desc'] = substr(strip_tags($data['berita']['konten']), 0, 160) . '...';
        if (!empty($data['berita']['gambar'])) {
            $data['meta_image'] = filter_var($data['berita']['gambar'], FILTER_VALIDATE_URL) ? $data['berita']['gambar'] : BASEURL . '/' . $data['berita']['gambar'];
        }

        $this->view('templates/header', $data);
        $this->view('berita/detail', $data);
        $this->view('templates/footer', $data);
    }
}
