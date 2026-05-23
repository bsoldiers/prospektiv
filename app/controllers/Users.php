<?php

class Users extends Controller {
    public function __construct()
    {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/auth');
            exit;
        }
        if($_SESSION['user_role'] != 'super_admin') {
            die('Akses ditolak. Hanya untuk super admin.');
        }
    }

    public function index()
    {
        $data['title'] = 'Manage Users - Prospektiv.id';
        $data['users'] = $this->model('User_model')->getAllUsers();
        $this->view('users/index', $data);
    }

    public function store()
    {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            if($this->model('User_model')->addUser($_POST) > 0) {
                $_SESSION['flash'] = 'User berhasil ditambahkan.';
            } else {
                $_SESSION['flash'] = 'Gagal menambahkan user. Pastikan email unik.';
            }
            header('Location: ' . BASEURL . '/users');
            exit;
        }
    }

    public function delete($id)
    {
        // Prevent deleting oneself
        if($id == $_SESSION['user_id']) {
            $_SESSION['flash'] = 'Tidak bisa menghapus akun sendiri.';
        } else {
            if($this->model('User_model')->deleteUser($id) > 0) {
                $_SESSION['flash'] = 'User berhasil dihapus.';
            }
        }
        header('Location: ' . BASEURL . '/users');
        exit;
    }
}
