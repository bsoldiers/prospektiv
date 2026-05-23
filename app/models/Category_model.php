<?php

class Category_model {
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllCategories()
    {
        $this->db->query('SELECT * FROM categories ORDER BY name ASC');
        return $this->db->resultSet();
    }

    public function getCategoryById($id)
    {
        $this->db->query('SELECT * FROM categories WHERE id = :id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function getCategoryBySlug($slug)
    {
        $this->db->query('SELECT * FROM categories WHERE slug = :slug');
        $this->db->bind('slug', $slug);
        return $this->db->single();
    }

    public function addCategory($data)
    {
        $query = "INSERT INTO categories (name, slug) VALUES (:name, :slug)";
        $this->db->query($query);
        $this->db->bind('name', $data['name']);
        
        // Simple slug generation
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['name'])));
        $this->db->bind('slug', $slug);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deleteCategory($id)
    {
        $this->db->query('DELETE FROM categories WHERE id = :id');
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}
