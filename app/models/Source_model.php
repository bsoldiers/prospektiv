<?php

class Source_model {
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getSourcesByArticle($article_id)
    {
        $this->db->query('SELECT * FROM article_sources WHERE article_id = :article_id ORDER BY sort_order ASC, id ASC');
        $this->db->bind('article_id', $article_id);
        return $this->db->resultSet();
    }

    public function addSource($data)
    {
        $query = "INSERT INTO article_sources (article_id, source_name, source_url, sort_order) 
                  VALUES (:article_id, :source_name, :source_url, :sort_order)";
        $this->db->query($query);
        $this->db->bind('article_id', $data['article_id']);
        $this->db->bind('source_name', $data['source_name']);
        $this->db->bind('source_url', $data['source_url'] ?? null);
        $this->db->bind('sort_order', $data['sort_order'] ?? 0);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deleteSource($id)
    {
        $this->db->query('DELETE FROM article_sources WHERE id = :id');
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}
