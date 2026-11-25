<?php
class User_model {
    private $table = 'users';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getUserByEmail($email) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE email = :email");
        $this->db->bind(':email', $email);
        return $this->db->single();
    }

    public function getUserById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function updatePasswordByEmail($email, $hashedPassword) {
        $this->db->query("UPDATE " . $this->table . " SET password = :password WHERE email = :email");
        $this->db->bind(':password', $hashedPassword);
        $this->db->bind(':email', $email);
        return $this->db->execute();
    }

    public function register($data) {
        $query = "INSERT INTO " . $this->table . " (nama, email, password) VALUES (:nama, :email, :password)";
        $this->db->query($query);
        $this->db->bind(':nama', $data['nama']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':password', password_hash($data['password'], PASSWORD_DEFAULT));
        return $this->db->execute();
    }

    public function updateProfile($data) {
        $query = "UPDATE " . $this->table . " 
                  SET nama = :nama, telepon = :telepon, alamat = :alamat";
        
        if (isset($data['foto'])) {
            $query .= ", foto = :foto";
        }
        
        $query .= " WHERE id = :id";

        $this->db->query($query);
        $this->db->bind(':nama', $data['nama']);
        $this->db->bind(':telepon', $data['telepon']);
        $this->db->bind(':alamat', $data['alamat']);
        $this->db->bind(':id', $data['id']);
        
        if (isset($data['foto'])) {
            $this->db->bind(':foto', $data['foto']);
        }

        return $this->db->execute();
    }

    public function getUserByAffiliateCode($code) {
        $this->db->query('SELECT * FROM users WHERE affiliate_code = :code');
        $this->db->bind(':code', $code);
        return $this->db->single();
    }

    // Admin Methods
    public function getAllUsers() {
        $this->db->query("SELECT * FROM " . $this->table . " ORDER BY created_at DESC");
        return $this->db->resultSet();
    }
    
    public function getUsersByRole($role) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE role = :role ORDER BY nama ASC");
        $this->db->bind(':role', $role);
        return $this->db->resultSet();
    }

    public function tambahUser($data) {
        $query = "INSERT INTO " . $this->table . " (nama, email, password, role) VALUES (:nama, :email, :password, :role)";
        $this->db->query($query);
        $this->db->bind(':nama', $data['nama']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':password', password_hash($data['password'], PASSWORD_DEFAULT));
        $this->db->bind(':role', $data['role']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function ubahUser($data) {
        $query = "UPDATE " . $this->table . " SET nama = :nama, email = :email, role = :role";
        
        if(!empty($data['password'])) {
            $query .= ", password = :password";
        }
        
        $query .= " WHERE id = :id";

        $this->db->query($query);
        $this->db->bind(':nama', $data['nama']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':role', $data['role']);
        $this->db->bind(':id', $data['id']);

        if(!empty($data['password'])) {
            $this->db->bind(':password', password_hash($data['password'], PASSWORD_DEFAULT));
        }

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function hapusUser($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}
