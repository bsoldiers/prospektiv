<?php

class Kategori extends Controller {
    public function index($slug = '')
    {
        if(empty($slug)) {
            header('Location: ' . BASEURL);
            exit;
        }

        $categoryModel = $this->model('Category_model');
        $category = $categoryModel->getCategoryBySlug($slug);

        if(!$category) {
            die("Kategori tidak ditemukan.");
        }

        $data['title'] = htmlspecialchars($category['name']) . ' - Prospektiv.id';
        $data['category'] = $category;
        
        // Fetch all published articles inside this category
        $data['articles'] = $this->model('Article_model')->getPublishedArticlesByCategory($category['id']);
        
        // Get global settings
        $data['settings'] = $this->model('Setting_model')->getAllSettings();

        // Render front-end category view template
        $this->view('front/kategori', $data);
    }
}
