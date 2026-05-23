<?php

class Analytics_model {
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getSummaryStats()
    {
        // 1. Total views
        $this->db->query('SELECT SUM(views) as total_views FROM articles');
        $viewsResult = $this->db->single();
        $totalViews = $viewsResult ? (int)$viewsResult['total_views'] : 0;

        // 2. Total articles
        $this->db->query('SELECT COUNT(*) as total_articles FROM articles');
        $articlesResult = $this->db->single();
        $totalArticles = $articlesResult ? (int)$articlesResult['total_articles'] : 0;

        // 3. Published articles
        $this->db->query("SELECT COUNT(*) as published_articles FROM articles WHERE status = 'published'");
        $publishedResult = $this->db->single();
        $publishedArticles = $publishedResult ? (int)$publishedResult['published_articles'] : 0;

        // 4. Draft articles
        $this->db->query("SELECT COUNT(*) as draft_articles FROM articles WHERE status = 'draft'");
        $draftResult = $this->db->single();
        $draftArticles = $draftResult ? (int)$draftResult['draft_articles'] : 0;

        // 5. Total categories
        $this->db->query('SELECT COUNT(*) as total_categories FROM categories');
        $categoriesResult = $this->db->single();
        $totalCategories = $categoriesResult ? (int)$categoriesResult['total_categories'] : 0;

        // 6. Total users
        $this->db->query('SELECT COUNT(*) as total_users FROM users');
        $usersResult = $this->db->single();
        $totalUsers = $usersResult ? (int)$usersResult['total_users'] : 0;

        return [
            'total_views' => $totalViews,
            'total_articles' => $totalArticles,
            'published_articles' => $publishedArticles,
            'draft_articles' => $draftArticles,
            'total_categories' => $totalCategories,
            'total_users' => $totalUsers
        ];
    }

    public function getViewsByCategory()
    {
        $this->db->query("
            SELECT c.name as category_name, COALESCE(SUM(a.views), 0) as total_views 
            FROM categories c 
            LEFT JOIN articles a ON c.id = a.category_id 
            GROUP BY c.id, c.name 
            ORDER BY total_views DESC
        ");
        return $this->db->resultSet();
    }

    public function getViewsByAuthor()
    {
        $this->db->query("
            SELECT u.name as author_name, COALESCE(SUM(a.views), 0) as total_views 
            FROM users u 
            LEFT JOIN articles a ON u.id = a.author_id 
            GROUP BY u.id, u.name 
            ORDER BY total_views DESC
        ");
        return $this->db->resultSet();
    }

    public function getTopArticles($limit = 10)
    {
        $this->db->query("
            SELECT a.title, COALESCE(a.views, 0) as views, a.slug, c.name as category_name, u.name as author_name, a.status, a.published_at 
            FROM articles a 
            LEFT JOIN categories c ON a.category_id = c.id 
            LEFT JOIN users u ON a.author_id = u.id 
            ORDER BY a.views DESC 
            LIMIT :limit
        ");
        $this->db->bind('limit', $limit);
        return $this->db->resultSet();
    }
}
