<?php
class Bundle extends Controller {
    public function index() {
        $data['title'] = 'Paket Hemat (Bundling) - Ma Chung Press';
        
        $bundleModel = $this->model('Bundle_model');
        $data['bundles'] = $bundleModel->getAllBundles();
        
        // Ambil isi buku untuk tiap bundle agar bisa ditampilkan cover-covernya
        foreach ($data['bundles'] as &$bundle) {
            $bundle['books'] = $bundleModel->getBooksInBundle($bundle['id']);
            
            // Hitung harga normal (sebelum diskon bundle)
            $normal_price = 0;
            foreach ($bundle['books'] as $book) {
                $normal_price += $book['harga'];
            }
            $bundle['normal_price'] = $normal_price;
        }

        $this->view('templates/header', $data);
        $this->view('bundle/index', $data);
        $this->view('templates/footer', $data);
    }

    public function detail($id) {
        $bundleModel = $this->model('Bundle_model');
        $data['bundle'] = $bundleModel->getBundleById($id);
        
        if (!$data['bundle']) {
            header('Location: ' . BASEURL . '/bundle');
            exit;
        }

        $data['title'] = $data['bundle']['judul'] . ' - Ma Chung Press';
        $data['books'] = $bundleModel->getBooksInBundle($id);
        
        $normal_price = 0;
        foreach ($data['books'] as $book) {
            $normal_price += $book['harga'];
        }
        $data['normal_price'] = $normal_price;

        $this->view('templates/header', $data);
        $this->view('bundle/detail', $data);
        $this->view('templates/footer', $data);
    }
}
