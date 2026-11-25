<?php
class Buku_model {
    private $table = 'books';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllBuku($search = null, $category = null, $sort = null, $min_price = null, $max_price = null, $limit = null, $offset = null, $is_ebook = false) {
        $query = "SELECT * FROM " . $this->table;
        $conditions = [];
        $params = [];

        if ($search) {
            $conditions[] = "(judul LIKE :search OR penulis LIKE :search OR deskripsi LIKE :search)";
            $params[':search'] = '%' . $search . '%';
        }

        if ($category && $category !== 'Semua Kategori') {
            $conditions[] = "kategori = :category";
            $params[':category'] = $category;
        }
        
        if ($min_price !== null) {
            $conditions[] = "harga >= :min_price";
            $params[':min_price'] = $min_price;
        }

        if ($max_price !== null) {
            $conditions[] = "harga <= :max_price";
            $params[':max_price'] = $max_price;
        }

        if ($is_ebook) {
            $conditions[] = "(file_pdf IS NOT NULL AND file_pdf != '')";
        }

        if (!empty($conditions)) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }

        // Apply sorting
        if ($sort === 'termahal') {
            $query .= " ORDER BY harga DESC, id DESC";
        } elseif ($sort === 'termurah') {
            $query .= " ORDER BY harga ASC, id DESC";
        } elseif ($sort === 'az') {
            $query .= " ORDER BY judul ASC, id DESC";
        } else {
            $query .= " ORDER BY id DESC";
        }

        if ($limit !== null && $offset !== null) {
            $query .= " LIMIT :limit OFFSET :offset";
            $params[':limit'] = (int)$limit;
            $params[':offset'] = (int)$offset;
        }

        $this->db->query($query);
        
        foreach ($params as $param => $value) {
            if ($param === ':limit' || $param === ':offset') {
                $this->db->bind($param, $value, PDO::PARAM_INT);
            } else {
                $this->db->bind($param, $value);
            }
        }

        return $this->db->resultSet();
    }

    public function getTotalBuku($search = null, $category = null, $min_price = null, $max_price = null, $is_ebook = false) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $conditions = [];
        $params = [];

        if ($search) {
            $conditions[] = "(judul LIKE :search OR penulis LIKE :search OR deskripsi LIKE :search)";
            $params[':search'] = '%' . $search . '%';
        }

        if ($category && $category !== 'Semua Kategori') {
            $conditions[] = "kategori = :category";
            $params[':category'] = $category;
        }
        
        if ($min_price !== null) {
            $conditions[] = "harga >= :min_price";
            $params[':min_price'] = $min_price;
        }

        if ($max_price !== null) {
            $conditions[] = "harga <= :max_price";
            $params[':max_price'] = $max_price;
        }

        if ($is_ebook) {
            $conditions[] = "(file_pdf IS NOT NULL AND file_pdf != '')";
        }

        if (!empty($conditions)) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }

        $this->db->query($query);
        foreach ($params as $param => $value) {
            $this->db->bind($param, $value);
        }

        $row = $this->db->single();
        return $row ? (int)$row['total'] : 0;
    }

    public function getBukuById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getLatestBuku($limit = 4) {
        $this->db->query("SELECT * FROM " . $this->table . " ORDER BY id DESC LIMIT :limit");
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    public function getBestSellerBuku($limit = 4) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE is_best_seller = 1 ORDER BY id DESC LIMIT :limit");
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        $result = $this->db->resultSet();
        // Fallback if no best sellers found
        if (empty($result)) {
            return $this->getLatestBuku($limit);
        }
        return $result;
    }

    public function getCategories() {
        $this->db->query("SELECT DISTINCT kategori FROM " . $this->table . " WHERE kategori IS NOT NULL AND kategori != ''");
        return $this->db->resultSet();
    }

    public function updateStock($id, $qty) {
        $this->db->query("UPDATE " . $this->table . " SET stok = stok - :qty WHERE id = :id AND stok >= :qty");
        $this->db->bind(':id', $id);
        $this->db->bind(':qty', $qty);
        return $this->db->execute();
    }

    public function tambahBuku($data) {
        $query = "INSERT INTO " . $this->table . " (judul, penulis, isbn, penerbit, tahun_terbit, kategori, harga, stok, deskripsi, gambar, halaman, ukuran, is_open_access) 
                  VALUES (:judul, :penulis, :isbn, :penerbit, :tahun_terbit, :kategori, :harga, :stok, :deskripsi, :gambar, :halaman, :ukuran, :is_open_access)";
        $this->db->query($query);
        $this->db->bind(':judul', $data['judul']);
        $this->db->bind(':penulis', $data['penulis']);
        $this->db->bind(':isbn', $data['isbn']);
        $this->db->bind(':penerbit', $data['penerbit']);
        $this->db->bind(':tahun_terbit', $data['tahun_terbit']);
        $this->db->bind(':kategori', $data['kategori']);
        $this->db->bind(':harga', $data['harga']);
        $this->db->bind(':stok', $data['stok']);
        $this->db->bind(':deskripsi', $data['deskripsi']);
        $this->db->bind(':gambar', $data['gambar']);
        $this->db->bind(':halaman', isset($data['halaman']) ? $data['halaman'] : 0);
        $this->db->bind(':ukuran', isset($data['ukuran']) ? $data['ukuran'] : '');
        $this->db->bind(':is_open_access', isset($data['is_open_access']) ? $data['is_open_access'] : 0);
        
        return $this->db->execute();
    }

    public function updateBuku($data) {
        $query = "UPDATE " . $this->table . " SET 
                  judul = :judul, penulis = :penulis, isbn = :isbn, penerbit = :penerbit, 
                  tahun_terbit = :tahun_terbit, kategori = :kategori, harga = :harga, 
                  stok = :stok, deskripsi = :deskripsi, gambar = :gambar, halaman = :halaman, 
                  ukuran = :ukuran, is_open_access = :is_open_access 
                  WHERE id = :id";
        $this->db->query($query);
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':judul', $data['judul']);
        $this->db->bind(':penulis', $data['penulis']);
        $this->db->bind(':isbn', $data['isbn']);
        $this->db->bind(':penerbit', $data['penerbit']);
        $this->db->bind(':tahun_terbit', $data['tahun_terbit']);
        $this->db->bind(':kategori', $data['kategori']);
        $this->db->bind(':harga', $data['harga']);
        $this->db->bind(':stok', $data['stok']);
        $this->db->bind(':deskripsi', $data['deskripsi']);
        $this->db->bind(':gambar', $data['gambar']);
        $this->db->bind(':halaman', isset($data['halaman']) ? $data['halaman'] : 0);
        $this->db->bind(':ukuran', isset($data['ukuran']) ? $data['ukuran'] : '');
        $this->db->bind(':is_open_access', isset($data['is_open_access']) ? $data['is_open_access'] : 0);
        
        return $this->db->execute();
    }

    public function deleteBuku($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function getRelatedBooks($kategori, $current_book_id, $limit = 4) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE kategori = :kategori AND id != :id ORDER BY RAND() LIMIT :limit");
        $this->db->bind(':kategori', $kategori);
        $this->db->bind(':id', $current_book_id);
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }
}
