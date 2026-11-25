<?php
class Promo_model {
    private $table = 'promos';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getPromoByCode($code) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE code = :code AND is_active = 1 AND valid_until >= CURDATE()");
        $this->db->bind(':code', strtoupper($code));
        return $this->db->single();
    }
}
