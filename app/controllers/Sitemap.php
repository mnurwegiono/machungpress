<?php

class Sitemap extends Controller {
    public function index() {
        // Retrieve dynamic data for the sitemap
        $bukuModel = $this->model('Buku_model');
        $books = $bukuModel->getAllBuku();
        
        // Output XML headers
        header("Content-Type: text/xml;charset=iso-8859-1");
        
        echo '<?xml version="1.0" encoding="UTF-8"?>';
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        
        // Static URLs
        $staticUrls = [
            '',
            '/buku',
            '/berita',
            '/halaman/tentang',
            '/halaman/faq',
            '/halaman/kontak'
        ];
        
        foreach ($staticUrls as $url) {
            echo '  <url>';
            echo '      <loc>' . BASEURL . $url . '</loc>';
            echo '      <changefreq>weekly</changefreq>';
            echo '      <priority>0.8</priority>';
            echo '  </url>';
        }
        
        // Dynamic Book URLs
        foreach ($books as $book) {
            echo '  <url>';
            echo '      <loc>' . BASEURL . '/buku/detail/' . $book['id'] . '</loc>';
            echo '      <changefreq>monthly</changefreq>';
            echo '      <priority>0.9</priority>';
            echo '  </url>';
        }
        
        echo '</urlset>';
    }
}
