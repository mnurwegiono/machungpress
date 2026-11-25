<?php
class Home extends Controller {
    public function index() {
        $data['title'] = 'Beranda - Ma Chung Press';
        
        $bukuModel = $this->model('Buku_model');
        $beritaModel = $this->model('Berita_model');
        
        // Fetch data for homepage sections
        $data['buku'] = $bukuModel->getLatestBuku(8);
        $data['kategori'] = $bukuModel->getCategories();
        $data['best_sellers'] = $bukuModel->getBestSellerBuku(4);
        $data['berita'] = $beritaModel->getLatestBerita(3);
        
        // Fetch Live Event
        $eventModel = $this->model('Event_model');
        $data['live_event'] = $eventModel->getLiveEvent();

        // Fetch banners (existing functionality)
        $bannerModel = $this->model('Banner_model');
        $data['banners'] = $bannerModel->getActiveBanners();

        $this->view('templates/header', $data);
        $this->view('home/index', $data);
        $this->view('templates/footer', $data);
    }

    public function notFound() {
        http_response_code(404);
        $data['title'] = '404 Tidak Ditemukan - Ma Chung Press';
        $this->view('templates/header', $data);
        $this->view('home/404');
        $this->view('templates/footer', $data);
    }
}
