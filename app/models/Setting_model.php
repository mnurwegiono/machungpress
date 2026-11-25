<?php
class Setting_model {
    private $table = 'settings';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllSettings() {
        $this->db->query("SELECT * FROM " . $this->table);
        $results = $this->db->resultSet();
        
        $settings = [];
        foreach ($results as $row) {
            $settings[$row['key_name']] = $row['value'];
        }
        
        return $settings;
    }

    public function updateSettings($data) {
        $success = true;
        foreach ($data as $key => $value) {
            $this->db->query("UPDATE " . $this->table . " SET value = :value WHERE key_name = :key");
            $this->db->bind(':value', $value);
            $this->db->bind(':key', $key);
            
            if (!$this->db->execute()) {
                $success = false;
            }
        }
        return $success;
    }
}
