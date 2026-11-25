<?php
class Review_model {
    private $table = 'reviews';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function addReview($data) {
        $query = "INSERT INTO " . $this->table . " (user_id, book_id, rating, comment, status) VALUES (:user_id, :book_id, :rating, :comment, :status)";
        $this->db->query($query);
        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':book_id', $data['book_id']);
        $this->db->bind(':rating', $data['rating']);
        $this->db->bind(':comment', $data['comment']);
        $this->db->bind(':status', isset($data['status']) ? $data['status'] : 'approved'); // Defaults to approved as decided
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getReviewsByBook($bookId) {
        $query = "SELECT r.*, u.nama, u.foto 
                  FROM " . $this->table . " r 
                  JOIN users u ON r.user_id = u.id 
                  WHERE r.book_id = :book_id AND r.status = 'approved' 
                  ORDER BY r.created_at DESC";
        $this->db->query($query);
        $this->db->bind(':book_id', $bookId);
        return $this->db->resultSet();
    }

    public function getAverageRating($bookId) {
        $query = "SELECT AVG(rating) as avg_rating, COUNT(id) as total_reviews 
                  FROM " . $this->table . " 
                  WHERE book_id = :book_id AND status = 'approved'";
        $this->db->query($query);
        $this->db->bind(':book_id', $bookId);
        $result = $this->db->single();
        return [
            'rating' => $result['avg_rating'] ? round($result['avg_rating'], 1) : 0,
            'count' => $result['total_reviews']
        ];
    }
}
