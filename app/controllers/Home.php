<?php

class Home extends Controller {
    public function index()
    {
        $data['title'] = 'Prospektiv.id - Insight Bisnis dan Keuangan';
        
        // Pagination logic for Phase 6 (Infinite scroll preparation)
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 5;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $offset = ($page - 1) * $limit;

        $data['articles'] = $this->model('Article_model')->getPublishedArticles($limit, $offset);
        $data['settings'] = $this->model('Setting_model')->getAllSettings();
        
        $this->view('front/index', $data);
    }
}
