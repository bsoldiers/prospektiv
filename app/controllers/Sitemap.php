<?php

class Sitemap extends Controller {
    public function index()
    {
        // Output as XML
        header("Content-Type: application/xml; charset=utf-8");
        
        $articles = $this->model('Article_model')->getPublishedArticles(1000, 0); // Get up to 1000 articles
        
        echo '<?xml version="1.0" encoding="UTF-8"?>';
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        
        // Homepage
        echo '<url>';
        echo '<loc>' . BASEURL . '/</loc>';
        echo '<changefreq>daily</changefreq>';
        echo '<priority>1.0</priority>';
        echo '</url>';

        // Articles
        foreach($articles as $article) {
            echo '<url>';
            $article_url = BASEURL . '/artikel/' . date('Y/m/d', strtotime($article['created_at'])) . '/' . $article['id'] . '/' . $article['slug'];
            echo '<loc>' . $article_url . '</loc>';
            // format date to W3C Datetime (ISO 8601)
            echo '<lastmod>' . date('c', strtotime($article['created_at'])) . '</lastmod>';
            echo '<changefreq>weekly</changefreq>';
            echo '<priority>0.8</priority>';
            echo '</url>';
        }
        
        echo '</urlset>';
        exit;
    }
}
