<?php

class Section_model {
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getSectionsByArticle($article_id)
    {
        $this->db->query('SELECT * FROM article_sections WHERE article_id = :article_id ORDER BY sort_order ASC, id ASC');
        $this->db->bind('article_id', $article_id);
        return $this->db->resultSet();
    }

    public function addSection($data)
    {
        $query = "INSERT INTO article_sections (article_id, title, slug, content, sort_order) 
                  VALUES (:article_id, :title, :slug, :content, :sort_order)";
        $this->db->query($query);
        $this->db->bind('article_id', $data['article_id']);
        $this->db->bind('title', $data['title']);
        $this->db->bind('slug', strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['title']))));
        $this->db->bind('content', $data['content']);
        $this->db->bind('sort_order', $data['sort_order'] ?? 0);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deleteSection($id)
    {
        $this->db->query('DELETE FROM article_sections WHERE id = :id');
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function updateSection($data)
    {
        $query = "UPDATE article_sections SET 
                    title = :title, 
                    slug = :slug, 
                    content = :content, 
                    sort_order = :sort_order 
                  WHERE id = :id";
        $this->db->query($query);
        $this->db->bind('title', $data['title']);
        $this->db->bind('slug', strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['title']))));
        $this->db->bind('content', $data['content']);
        $this->db->bind('sort_order', $data['sort_order'] ?? 0);
        $this->db->bind('id', $data['section_id']);
        $this->db->execute();
        return $this->db->rowCount();
    }
}
