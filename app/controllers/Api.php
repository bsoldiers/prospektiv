<?php

class Api extends Controller {
    public function articles()
    {
        // Set header to JSON
        header('Content-Type: application/json');

        // Infinite scroll logic
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 5;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 2; // Default to page 2 since page 1 is loaded on initial render
        $offset = ($page - 1) * $limit;

        $articles = $this->model('Article_model')->getPublishedArticles($limit, $offset);

        // Format dates and image URLs for the frontend
        $formatted_articles = [];
        foreach($articles as $article) {
            $formatted_articles[] = [
                'title' => htmlspecialchars($article['title']),
                'slug' => $article['slug'],
                'category_name' => htmlspecialchars($article['category_name'] ?? 'Uncategorized'),
                'release_date' => date('d F Y', strtotime($article['created_at'])),
                'url' => BASEURL . '/artikel/' . date('Y/m/d', strtotime($article['created_at'])) . '/' . $article['id'] . '/' . $article['slug'],
                'featured_image' => !empty($article['featured_image']) ? BASEURL . '/' . $article['featured_image'] : BASEURL . '/img/image1.jpg'
            ];
        }

        echo json_encode([
            'status' => 'success',
            'data' => $formatted_articles,
            'page' => $page,
            'has_more' => count($formatted_articles) == $limit
        ]);
        exit;
    }
}
