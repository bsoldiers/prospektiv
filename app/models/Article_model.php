<?php

class Article_model {
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllArticles()
    {
        $this->db->query('SELECT articles.*, categories.name as category_name, categories.slug as category_slug, users.name as author_name 
                          FROM articles 
                          LEFT JOIN categories ON articles.category_id = categories.id 
                          LEFT JOIN users ON articles.author_id = users.id 
                          ORDER BY articles.created_at DESC');
        return $this->db->resultSet();
    }

    public function getArticleById($id)
    {
        $this->db->query('SELECT * FROM articles WHERE id = :id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function getArticleByIdWithDetails($id)
    {
        $this->db->query('SELECT articles.*, categories.name as category_name, categories.slug as category_slug, users.name as author_name 
                          FROM articles 
                          LEFT JOIN categories ON articles.category_id = categories.id 
                          LEFT JOIN users ON articles.author_id = users.id 
                          WHERE articles.id = :id AND articles.status = "published"');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function getArticleBySlug($slug)
    {
        $this->db->query('SELECT articles.*, categories.name as category_name, categories.slug as category_slug, users.name as author_name 
                          FROM articles 
                          LEFT JOIN categories ON articles.category_id = categories.id 
                          LEFT JOIN users ON articles.author_id = users.id 
                          WHERE articles.slug = :slug AND articles.status = "published"');
        $this->db->bind('slug', $slug);
        return $this->db->single();
    }

    public function getPublishedArticles($limit = 10, $offset = 0)
    {
        $this->db->query('SELECT articles.*, categories.name as category_name, categories.slug as category_slug 
                          FROM articles 
                          LEFT JOIN categories ON articles.category_id = categories.id 
                          WHERE articles.status = "published" 
                          ORDER BY articles.created_at DESC 
                          LIMIT :limit OFFSET :offset');
        $this->db->bind('limit', $limit, PDO::PARAM_INT);
        $this->db->bind('offset', $offset, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    public function getPublishedArticlesByCategory($category_id)
    {
        $this->db->query('SELECT articles.*, categories.name as category_name, categories.slug as category_slug, users.name as author_name 
                          FROM articles 
                          LEFT JOIN categories ON articles.category_id = categories.id 
                          LEFT JOIN users ON articles.author_id = users.id 
                          WHERE articles.category_id = :category_id AND articles.status = "published" 
                          ORDER BY articles.created_at DESC');
        $this->db->bind('category_id', $category_id);
        return $this->db->resultSet();
    }

    public function getPopularArticles($limit = 5)
    {
        $this->db->query('SELECT articles.*, categories.name as category_name, categories.slug as category_slug 
                          FROM articles 
                          LEFT JOIN categories ON articles.category_id = categories.id 
                          WHERE articles.status = "published" 
                          ORDER BY articles.views DESC, articles.created_at DESC 
                          LIMIT :limit');
        $this->db->bind('limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    public function incrementViews($id)
    {
        $this->db->query('UPDATE articles SET views = views + 1 WHERE id = :id');
        $this->db->bind('id', $id);
        $this->db->execute();
    }

    public function addArticle($data, $author_id)
    {
        $query = "INSERT INTO articles (title, slug, excerpt, category_id, author_id, status, featured_image) 
                  VALUES (:title, :slug, :excerpt, :category_id, :author_id, :status, :featured_image)";
        $this->db->query($query);
        $this->db->bind('title', $data['title']);
        $this->db->bind('slug', strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['title']))));
        $this->db->bind('excerpt', $data['excerpt']);
        $this->db->bind('category_id', $data['category_id']);
        $this->db->bind('author_id', $author_id);
        $this->db->bind('status', $data['status']);
        $this->db->bind('featured_image', $data['featured_image'] ?? null);

        $this->db->execute();
        return $this->db->lastInsertId(); // Return ID for adding sections later
    }

    public function updateArticle($data)
    {
        $query = "UPDATE articles SET 
                    title = :title, 
                    slug = :slug, 
                    excerpt = :excerpt, 
                    category_id = :category_id, 
                    status = :status";
                    
        if(!empty($data['featured_image'])) {
            $query .= ", featured_image = :featured_image";
        }
        
        $query .= " WHERE id = :id";
        
        $this->db->query($query);
        $this->db->bind('title', $data['title']);
        $this->db->bind('slug', strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['title']))));
        $this->db->bind('excerpt', $data['excerpt']);
        $this->db->bind('category_id', $data['category_id']);
        $this->db->bind('status', $data['status']);
        $this->db->bind('id', $data['id']);

        if(!empty($data['featured_image'])) {
            $this->db->bind('featured_image', $data['featured_image']);
        }

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deleteArticle($id)
    {
        $this->db->query('DELETE FROM articles WHERE id = :id');
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function importFullArticle($data)
    {
        try {
            $this->db->beginTransaction();

            // Insert Article
            $query = "INSERT INTO articles (title, slug, excerpt, category_id, author_id, status, featured_image) 
                      VALUES (:title, :slug, :excerpt, :category_id, :author_id, :status, :featured_image)";
            $this->db->query($query);
            $this->db->bind('title', $data['title']);
            $this->db->bind('slug', strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['title']))));
            $this->db->bind('excerpt', $data['excerpt']);
            $this->db->bind('category_id', $data['category_id']);
            $this->db->bind('author_id', $data['author_id']);
            $this->db->bind('status', $data['status'] ?? 'draft');
            $this->db->bind('featured_image', $data['featured_image']);
            $this->db->execute();

            $article_id = $this->db->lastInsertId();

            // Insert Sections
            if(!empty($data['sections']) && is_array($data['sections'])) {
                foreach($data['sections'] as $sec) {
                    $qSec = "INSERT INTO article_sections (article_id, title, slug, content, sort_order) 
                             VALUES (:article_id, :title, :slug, :content, :sort_order)";
                    $this->db->query($qSec);
                    $this->db->bind('article_id', $article_id);
                    $this->db->bind('title', $sec['title']);
                    $this->db->bind('slug', strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $sec['title']))));
                    $this->db->bind('content', $sec['content']);
                    $this->db->bind('sort_order', $sec['sort_order'] ?? 0);
                    $this->db->execute();
                }
            }

            // Insert Sources
            if(!empty($data['sources']) && is_array($data['sources'])) {
                foreach($data['sources'] as $src) {
                    $qSrc = "INSERT INTO article_sources (article_id, source_name, source_url, sort_order) 
                             VALUES (:article_id, :source_name, :source_url, :sort_order)";
                    $this->db->query($qSrc);
                    $this->db->bind('article_id', $article_id);
                    $this->db->bind('source_name', $src['name']);
                    $this->db->bind('source_url', $src['url'] ?? '');
                    $this->db->bind('sort_order', $src['sort_order'] ?? 0);
                    $this->db->execute();
                }
            }

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
}
