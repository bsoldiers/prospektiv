<?php

class Artikel extends Controller {
    public function index($param1 = '', $param2 = '', $param3 = '', $param4 = '', $param5 = '')
    {
        $articleModel = $this->model('Article_model');
        $article = null;

        // Detect if new URL format is used: Year is 4 digits numeric, and ID (param4) is numeric
        if (is_numeric($param1) && strlen($param1) === 4 && !empty($param4) && is_numeric($param4)) {
            $year = $param1;
            $month = $param2;
            $day = $param3;
            $id = $param4;
            $slug = $param5;
            
            $article = $articleModel->getArticleByIdWithDetails($id);
            
            // Safety/SEO check: If article exists but slug or date mismatch, redirect to canonical URL
            if ($article) {
                $articleYear = date('Y', strtotime($article['created_at']));
                $articleMonth = date('m', strtotime($article['created_at']));
                $articleDay = date('d', strtotime($article['created_at']));
                
                if ($articleYear !== $year || $articleMonth !== $month || $articleDay !== $day || $article['slug'] !== $slug) {
                    // Redirect to the correct/canonical new URL
                    $canonicalUrl = BASEURL . '/artikel/' . $articleYear . '/' . $articleMonth . '/' . $articleDay . '/' . $article['id'] . '/' . $article['slug'];
                    header('Location: ' . $canonicalUrl, true, 301);
                    exit;
                }
            }
        } else {
            // Old format: /artikel/slug
            $slug = $param1;
            if (empty($slug)) {
                header('Location: ' . BASEURL);
                exit;
            }
            $article = $articleModel->getArticleBySlug($slug);
            
            // SEO: Redirect old format to the new YYYY/MM/DD/ID/slug format!
            if ($article) {
                $articleYear = date('Y', strtotime($article['created_at']));
                $articleMonth = date('m', strtotime($article['created_at']));
                $articleDay = date('d', strtotime($article['created_at']));
                
                $canonicalUrl = BASEURL . '/artikel/' . $articleYear . '/' . $articleMonth . '/' . $articleDay . '/' . $article['id'] . '/' . $article['slug'];
                header('Location: ' . $canonicalUrl, true, 301);
                exit;
            }
        }

        if(!$article) {
            // 404 Not Found handling
            die("Artikel tidak ditemukan atau belum dipublish.");
        }

        // Increment views
        $this->model('Article_model')->incrementViews($article['id']);

        $data['title'] = $article['title'] . ' - Prospektiv.id';
        $data['article'] = $article;
        $data['sections'] = $this->model('Section_model')->getSectionsByArticle($article['id']);
        $data['sources'] = $this->model('Source_model')->getSourcesByArticle($article['id']);
        
        // Get popular articles for recommendation
        $data['popular_articles'] = $this->model('Article_model')->getPopularArticles(5);
        
        // Get global settings
        $data['settings'] = $this->model('Setting_model')->getAllSettings();

        $this->view('front/read', $data);
    }
}
