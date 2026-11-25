<?php
class Banner_model {
    private $table = 'banners';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllBanners() {
        $this->db->query("SELECT * FROM " . $this->table . " ORDER BY order_num ASC, id DESC");
        return $this->db->resultSet();
    }

    public function getActiveBanners() {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE is_active = 1 ORDER BY order_num ASC, id DESC");
        return $this->db->resultSet();
    }

    public function getBannerById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function insertBanner($data) {
        $query = "INSERT INTO " . $this->table . " 
                    (title_primary, title_secondary, text_color, description, button_text, button_link, button_icon, image_type, image_content, is_active, order_num) 
                  VALUES 
                    (:title_primary, :title_secondary, :text_color, :description, :button_text, :button_link, :button_icon, :image_type, :image_content, :is_active, :order_num)";
        
        $this->db->query($query);
        $this->db->bind('title_primary', $data['title_primary']);
        $this->db->bind('title_secondary', $data['title_secondary']);
        $this->db->bind('text_color', $data['text_color']);
        $this->db->bind('description', $data['description']);
        $this->db->bind('button_text', $data['button_text']);
        $this->db->bind('button_link', $data['button_link']);
        $this->db->bind('button_icon', $data['button_icon']);
        $this->db->bind('image_type', $data['image_type']);
        $this->db->bind('image_content', $data['image_content']);
        $this->db->bind('is_active', $data['is_active']);
        $this->db->bind('order_num', $data['order_num']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function updateBanner($data) {
        $query = "UPDATE " . $this->table . " SET 
                    title_primary = :title_primary, 
                    title_secondary = :title_secondary, 
                    text_color = :text_color, 
                    description = :description, 
                    button_text = :button_text, 
                    button_link = :button_link, 
                    button_icon = :button_icon, 
                    image_type = :image_type, 
                    image_content = :image_content, 
                    is_active = :is_active, 
                    order_num = :order_num 
                  WHERE id = :id";
        
        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('title_primary', $data['title_primary']);
        $this->db->bind('title_secondary', $data['title_secondary']);
        $this->db->bind('text_color', $data['text_color']);
        $this->db->bind('description', $data['description']);
        $this->db->bind('button_text', $data['button_text']);
        $this->db->bind('button_link', $data['button_link']);
        $this->db->bind('button_icon', $data['button_icon']);
        $this->db->bind('image_type', $data['image_type']);
        $this->db->bind('image_content', $data['image_content']);
        $this->db->bind('is_active', $data['is_active']);
        $this->db->bind('order_num', $data['order_num']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deleteBanner($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind('id', $id);

        $this->db->execute();
        return $this->db->rowCount();
    }
}
