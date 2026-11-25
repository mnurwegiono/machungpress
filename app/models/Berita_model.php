<?php
class Berita_model {
    private $table = 'news';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllBerita() {
        $this->db->query("SELECT * FROM " . $this->table . " ORDER BY tanggal DESC, id DESC");
        return $this->db->resultSet();
    }

    public function getLatestBerita($limit = 3) {
        $this->db->query("SELECT * FROM " . $this->table . " ORDER BY tanggal DESC, id DESC LIMIT :limit");
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    public function getBeritaById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function tambahBerita($data) {
        $query = "INSERT INTO " . $this->table . " 
                    (judul, konten, gambar, kategori, penulis, tanggal) 
                  VALUES 
                    (:judul, :konten, :gambar, :kategori, :penulis, :tanggal)";
        
        $this->db->query($query);
        $this->db->bind(':judul', $data['judul']);
        $this->db->bind(':konten', $data['konten']);
        $this->db->bind(':gambar', $data['gambar']);
        $this->db->bind(':kategori', $data['kategori']);
        $this->db->bind(':penulis', $data['penulis']);
        $this->db->bind(':tanggal', date('Y-m-d')); // Current date
        
        $this->db->execute();
        
        return $this->db->rowCount();
    }

    public function hapusBerita($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $this->db->query($query);
        $this->db->bind(':id', $id);
        $this->db->execute();
        
        return $this->db->rowCount();
    }

    public function ubahBerita($data) {
        $query = "UPDATE " . $this->table . " SET 
                    judul = :judul, 
                    konten = :konten, 
                    kategori = :kategori, 
                    penulis = :penulis";
        
        // Include image update only if a new image was uploaded
        if(!empty($data['gambar'])) {
            $query .= ", gambar = :gambar";
        }
        
        $query .= " WHERE id = :id";
        
        $this->db->query($query);
        $this->db->bind(':judul', $data['judul']);
        $this->db->bind(':konten', $data['konten']);
        $this->db->bind(':kategori', $data['kategori']);
        $this->db->bind(':penulis', $data['penulis']);
        $this->db->bind(':id', $data['id']);

        if(!empty($data['gambar'])) {
            $this->db->bind(':gambar', $data['gambar']);
        }
        
        $this->db->execute();
        
        return $this->db->rowCount();
    }
}
