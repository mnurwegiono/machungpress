<?php
class Shipping_model {
    private $table = 'shipping_methods';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllShipping() {
        $this->db->query("SELECT * FROM " . $this->table . " ORDER BY id ASC");
        return $this->db->resultSet();
    }

    public function getActiveShipping() {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE is_active = 1 ORDER BY id ASC");
        return $this->db->resultSet();
    }

    public function insertShipping($data) {
        $query = "INSERT INTO " . $this->table . " (name, cost, estimated_days, is_active) VALUES (:name, :cost, :estimated_days, :is_active)";
        $this->db->query($query);
        $this->db->bind('name', $data['name']);
        $this->db->bind('cost', $data['cost']);
        $this->db->bind('estimated_days', $data['estimated_days']);
        $this->db->bind('is_active', isset($data['is_active']) ? 1 : 0);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function updateShipping($data) {
        $query = "UPDATE " . $this->table . " SET name = :name, cost = :cost, estimated_days = :estimated_days, is_active = :is_active WHERE id = :id";
        $this->db->query($query);
        $this->db->bind('name', $data['name']);
        $this->db->bind('cost', $data['cost']);
        $this->db->bind('estimated_days', $data['estimated_days']);
        $this->db->bind('is_active', isset($data['is_active']) ? 1 : 0);
        $this->db->bind('id', $data['id']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deleteShipping($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}
