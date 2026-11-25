<?php
class ManuskripReview_model {
    private $table = 'manuscript_reviews';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getReviewsByManuscriptId($manuscriptId) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE manuscript_id = :manuscript_id ORDER BY id ASC");
        $this->db->bind(':manuscript_id', $manuscriptId);
        return $this->db->resultSet();
    }
    
    public function getReviewsByReviewer($reviewerId) {
        $this->db->query("SELECT mr.*, m.judul, m.nama_penulis, m.file_naskah, m.status as manuscript_status
                          FROM " . $this->table . " mr 
                          JOIN manuscripts m ON mr.manuscript_id = m.id 
                          WHERE mr.reviewer_id = :reviewer_id 
                          ORDER BY mr.created_at DESC");
        $this->db->bind(':reviewer_id', $reviewerId);
        return $this->db->resultSet();
    }
    
    public function assignReviewer($manuscriptId, $reviewerId, $reviewerNama) {
        $query = "INSERT INTO " . $this->table . " (manuscript_id, reviewer_id, reviewer_nama, status) 
                  VALUES (:manuscript_id, :reviewer_id, :reviewer_nama, 'assigned')";
        $this->db->query($query);
        $this->db->bind(':manuscript_id', $manuscriptId);
        $this->db->bind(':reviewer_id', $reviewerId);
        $this->db->bind(':reviewer_nama', $reviewerNama);
        return $this->db->execute();
    }

    public function submitReview($id, $reviewerId, $data) {
        $query = "UPDATE " . $this->table . " 
                  SET catatan = :catatan, rekomendasi = :rekomendasi, rating = :rating, status = 'completed'
                  WHERE id = :id AND reviewer_id = :reviewer_id";
        $this->db->query($query);
        $this->db->bind(':catatan', $data['catatan']);
        $this->db->bind(':rekomendasi', $data['rekomendasi']);
        $this->db->bind(':rating', $data['rating']);
        $this->db->bind(':id', $id);
        $this->db->bind(':reviewer_id', $reviewerId);
        return $this->db->execute();
    }
}
