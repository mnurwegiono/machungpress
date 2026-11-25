<?php
class Event_model {
    private $table = 'events';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllEvents() {
        $query = "SELECT e.*, b.judul as book_judul, b.gambar as book_gambar 
                  FROM " . $this->table . " e
                  LEFT JOIN books b ON e.related_book_id = b.id
                  ORDER BY FIELD(e.status, 'Live', 'Upcoming', 'Ended'), e.tanggal_mulai ASC, e.waktu_mulai ASC";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    public function getEventById($id) {
        $query = "SELECT e.*, b.judul as book_judul, b.penulis as book_penulis, b.harga as book_harga, b.gambar as book_gambar, b.is_preorder, b.preorder_target, b.preorder_current, b.preorder_deadline, b.stok 
                  FROM " . $this->table . " e
                  LEFT JOIN books b ON e.related_book_id = b.id
                  WHERE e.id = :id";
        $this->db->query($query);
        $this->db->bind(':id', $id);
        return $this->db->single();
    }
    
    public function getLiveEvent() {
        $query = "SELECT e.*, b.judul as book_judul, b.gambar as book_gambar 
                  FROM " . $this->table . " e
                  LEFT JOIN books b ON e.related_book_id = b.id
                  WHERE e.status = 'Live' LIMIT 1";
        $this->db->query($query);
        return $this->db->single();
    }
}
