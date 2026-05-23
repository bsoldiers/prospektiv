<?php

class Categories extends Controller {
    public function __construct()
    {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/auth');
            exit;
        }
    }

    public function index()
    {
        $data['title'] = 'Categories - Prospektiv.id';
        $data['categories'] = $this->model('Category_model')->getAllCategories();
        $this->view('categories/index', $data);
    }

    public function store()
    {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            if($this->model('Category_model')->addCategory($_POST) > 0) {
                $_SESSION['flash'] = 'Kategori berhasil ditambahkan.';
            } else {
                $_SESSION['flash'] = 'Kategori gagal ditambahkan.';
            }
            header('Location: ' . BASEURL . '/categories');
            exit;
        }
    }

    public function delete($id)
    {
        if($this->model('Category_model')->deleteCategory($id) > 0) {
            $_SESSION['flash'] = 'Kategori berhasil dihapus.';
        }
        header('Location: ' . BASEURL . '/categories');
        exit;
    }
}
