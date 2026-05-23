<?php

class Dashboard extends Controller {
    public function __construct()
    {
        // Protect the dashboard
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/auth');
            exit;
        }
    }

    public function index()
    {
        $data['title'] = 'Dashboard - Prospektiv.id';
        $data['user_name'] = $_SESSION['user_name'];
        $data['user_role'] = $_SESSION['user_role'];
        
        // Load analytics data
        $analyticsModel = $this->model('Analytics_model');
        $data['stats'] = $analyticsModel->getSummaryStats();
        $data['views_by_category'] = $analyticsModel->getViewsByCategory();
        $data['views_by_author'] = $analyticsModel->getViewsByAuthor();
        $data['top_articles'] = $analyticsModel->getTopArticles(5);
        
        $this->view('dashboard/index', $data);
    }
}
