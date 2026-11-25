<?php
class Token_model {
    private $table = 'password_resets';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function createToken($email, $token) {
        // Delete existing tokens for this email
        $this->db->query("DELETE FROM " . $this->table . " WHERE email = :email");
        $this->db->bind(':email', $email);
        $this->db->execute();

        // Insert new token
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $this->db->query("INSERT INTO " . $this->table . " (email, token, expires_at) VALUES (:email, :token, :expires)");
        $this->db->bind(':email', $email);
        $this->db->bind(':token', $token);
        $this->db->bind(':expires', $expires);
        return $this->db->execute();
    }

    public function getToken($token) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE token = :token AND expires_at > NOW()");
        $this->db->bind(':token', $token);
        return $this->db->single();
    }

    public function deleteToken($token) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE token = :token");
        $this->db->bind(':token', $token);
        return $this->db->execute();
    }
}
