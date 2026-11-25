<?php
class Message_model {
    private $table = 'contact_messages';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllMessages() {
        $this->db->query("SELECT * FROM " . $this->table . " ORDER BY created_at DESC");
        return $this->db->resultSet();
    }

    public function getUnreadCount() {
        $this->db->query("SELECT COUNT(*) as count FROM " . $this->table . " WHERE is_read = 0");
        $result = $this->db->single();
        return $result['count'];
    }

    public function getMessageById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function insertMessage($data) {
        $query = "INSERT INTO " . $this->table . " (name, email, subject, message) VALUES (:name, :email, :subject, :message)";
        $this->db->query($query);
        $this->db->bind('name', $data['name']);
        $this->db->bind('email', $data['email']);
        $this->db->bind('subject', $data['subject']);
        $this->db->bind('message', $data['message']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function markAsRead($id) {
        $query = "UPDATE " . $this->table . " SET is_read = 1 WHERE id = :id";
        $this->db->query($query);
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deleteMessage($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}
