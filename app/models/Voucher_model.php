<?php
class Voucher_model {
    private $table = 'vouchers';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllVouchers() {
        $this->db->query("SELECT * FROM " . $this->table . " ORDER BY id DESC");
        return $this->db->resultSet();
    }

    public function getVoucherById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function getVoucherByCode($code) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE code = :code");
        $this->db->bind('code', $code);
        return $this->db->single();
    }

    public function insertVoucher($data) {
        $query = "INSERT INTO " . $this->table . " 
                    (code, discount_type, discount_value, min_purchase, quota, is_active) 
                  VALUES 
                    (:code, :discount_type, :discount_value, :min_purchase, :quota, :is_active)";
        
        $this->db->query($query);
        $this->db->bind('code', strtoupper(trim($data['code'])));
        $this->db->bind('discount_type', $data['discount_type']);
        $this->db->bind('discount_value', $data['discount_value']);
        $this->db->bind('min_purchase', $data['min_purchase']);
        $this->db->bind('quota', empty($data['quota']) ? null : $data['quota']);
        $this->db->bind('is_active', $data['is_active']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function updateVoucher($data) {
        $query = "UPDATE " . $this->table . " SET 
                    code = :code, 
                    discount_type = :discount_type, 
                    discount_value = :discount_value, 
                    min_purchase = :min_purchase, 
                    quota = :quota, 
                    is_active = :is_active 
                  WHERE id = :id";
        
        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('code', strtoupper(trim($data['code'])));
        $this->db->bind('discount_type', $data['discount_type']);
        $this->db->bind('discount_value', $data['discount_value']);
        $this->db->bind('min_purchase', $data['min_purchase']);
        $this->db->bind('quota', empty($data['quota']) ? null : $data['quota']);
        $this->db->bind('is_active', $data['is_active']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deleteVoucher($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function checkAndApplyVoucher($code, $cartTotal) {
        $voucher = $this->getVoucherByCode(strtoupper(trim($code)));

        if (!$voucher) {
            return ['status' => false, 'message' => 'Kode voucher tidak ditemukan.'];
        }

        if ($voucher['is_active'] == 0) {
            return ['status' => false, 'message' => 'Kode voucher sudah tidak aktif.'];
        }

        if (!is_null($voucher['quota']) && $voucher['used_count'] >= $voucher['quota']) {
            return ['status' => false, 'message' => 'Kuota voucher telah habis.'];
        }

        if ($cartTotal < $voucher['min_purchase']) {
            return ['status' => false, 'message' => 'Minimal belanja Rp ' . number_format($voucher['min_purchase'], 0, ',', '.') . ' untuk menggunakan voucher ini.'];
        }

        // Calculate discount
        $discountAmount = 0;
        if ($voucher['discount_type'] == 'percent') {
            $discountAmount = ($cartTotal * $voucher['discount_value']) / 100;
        } else {
            $discountAmount = $voucher['discount_value'];
        }

        // Prevent negative total
        if ($discountAmount > $cartTotal) {
            $discountAmount = $cartTotal;
        }

        return [
            'status' => true,
            'message' => 'Voucher berhasil digunakan!',
            'data' => [
                'code' => $voucher['code'],
                'discount_amount' => $discountAmount
            ]
        ];
    }

    public function incrementUsage($code) {
        $this->db->query("UPDATE " . $this->table . " SET used_count = used_count + 1 WHERE code = :code");
        $this->db->bind('code', $code);
        $this->db->execute();
    }
}
