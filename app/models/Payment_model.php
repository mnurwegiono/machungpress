<?php
class Payment_model {
    private $table = 'payment_methods';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllPayments() {
        $this->db->query("SELECT * FROM " . $this->table . " ORDER BY id ASC");
        return $this->db->resultSet();
    }

    public function getActivePayments() {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE is_active = 1 ORDER BY id ASC");
        return $this->db->resultSet();
    }

    public function insertPayment($data) {
        $query = "INSERT INTO " . $this->table . " (name, description, account_number, is_active) VALUES (:name, :description, :account_number, :is_active)";
        $this->db->query($query);
        $this->db->bind('name', $data['name']);
        $this->db->bind('description', $data['description']);
        $this->db->bind('account_number', $data['account_number']);
        $this->db->bind('is_active', isset($data['is_active']) ? 1 : 0);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function updatePayment($data) {
        $query = "UPDATE " . $this->table . " SET name = :name, description = :description, account_number = :account_number, is_active = :is_active WHERE id = :id";
        $this->db->query($query);
        $this->db->bind('name', $data['name']);
        $this->db->bind('description', $data['description']);
        $this->db->bind('account_number', $data['account_number']);
        $this->db->bind('is_active', isset($data['is_active']) ? 1 : 0);
        $this->db->bind('id', $data['id']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deletePayment($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}
