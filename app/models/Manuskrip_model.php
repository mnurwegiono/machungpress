<?php
class Manuskrip_model {
    private $table = 'manuscripts';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function insert($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (user_id, judul, nama_penulis, email, telepon, kategori, abstrak, file_naskah, status) 
                  VALUES (:user_id, :judul, :nama_penulis, :email, :telepon, :kategori, :abstrak, :file_naskah, 'Pending')";
        
        $this->db->query($query);
        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':judul', $data['judul']);
        $this->db->bind(':nama_penulis', $data['nama_penulis']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':telepon', $data['telepon']);
        $this->db->bind(':kategori', $data['kategori']);
        $this->db->bind(':abstrak', $data['abstrak']);
        $this->db->bind(':file_naskah', $data['file_naskah']);

        return $this->db->execute();
    }

    public function getManuskripByUserId($userId) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE user_id = :user_id ORDER BY id DESC");
        $this->db->bind(':user_id', $userId);
        return $this->db->resultSet();
    }

    public function getManuskripById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function updateStatus($id, $status, $editorNotes = null) {
        $this->db->query("UPDATE " . $this->table . " SET status = :status, editor_notes = :editor_notes WHERE id = :id");
        $this->db->bind(':status', $status);
        $this->db->bind(':editor_notes', $editorNotes);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function uploadRevision($id, $fileName) {
        $this->db->query("UPDATE " . $this->table . " SET file_revisi = :file_revisi, status = 'Dalam Review' WHERE id = :id");
        $this->db->bind(':file_revisi', $fileName);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function getAllManuskripInReview() {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE status = 'Dalam Review' ORDER BY id DESC");
        return $this->db->resultSet();
    }

    public function getAllManuskrip() {
        $this->db->query("
            SELECT m.*, u.nama as reviewer_nama 
            FROM " . $this->table . " m
            LEFT JOIN users u ON m.reviewer_id = u.id
            ORDER BY m.id DESC
        ");
        return $this->db->resultSet();
    }

    public function getManuskripWithReviewer($id) {
        $this->db->query("
            SELECT m.*, u.nama as reviewer_nama, u.email as reviewer_email
            FROM " . $this->table . " m
            LEFT JOIN users u ON m.reviewer_id = u.id
            WHERE m.id = :id
        ");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function assignReviewer($manuskrip_id, $reviewer_id) {
        $this->db->query("UPDATE " . $this->table . " SET reviewer_id = :reviewer_id, status = 'Dalam Review' WHERE id = :id");
        $this->db->bind(':reviewer_id', $reviewer_id);
        $this->db->bind(':id', $manuskrip_id);
        return $this->db->execute();
    }

    public function getManuskripByReviewer($reviewer_id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE reviewer_id = :reviewer_id ORDER BY id DESC");
        $this->db->bind(':reviewer_id', $reviewer_id);
        return $this->db->resultSet();
    }

    public function updateManuskrip($data) {
        $query = "UPDATE " . $this->table . " 
                  SET judul = :judul, 
                      nama_penulis = :nama_penulis, 
                      email = :email, 
                      telepon = :telepon, 
                      kategori = :kategori, 
                      abstrak = :abstrak";
                      
        // Only update file_naskah if a new file is uploaded
        if (!empty($data['file_naskah'])) {
            $query .= ", file_naskah = :file_naskah";
        }
        
        $query .= " WHERE id = :id";
        
        $this->db->query($query);
        $this->db->bind(':judul', $data['judul']);
        $this->db->bind(':nama_penulis', $data['nama_penulis']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':telepon', $data['telepon']);
        $this->db->bind(':kategori', $data['kategori']);
        $this->db->bind(':abstrak', $data['abstrak']);
        $this->db->bind(':id', $data['id']);
        
        if (!empty($data['file_naskah'])) {
            $this->db->bind(':file_naskah', $data['file_naskah']);
        }
        
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deleteManuskrip($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getLaporanManuskrip($startDate, $endDate) {
        $this->db->query("
            SELECT * 
            FROM " . $this->table . " 
            WHERE DATE(created_at) BETWEEN :start_date AND :end_date
            ORDER BY created_at ASC
        ");
        $this->db->bind(':start_date', $startDate);
        $this->db->bind(':end_date', $endDate);
        return $this->db->resultSet();
    }

    public function getManuskripStatusCount() {
        $this->db->query("SELECT status, COUNT(*) as count FROM " . $this->table . " GROUP BY status");
        return $this->db->resultSet();
    }
}
