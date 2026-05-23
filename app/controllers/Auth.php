<?php

class Auth extends Controller {
    public function index()
    {
        // If already logged in, redirect to dashboard
        if(isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/dashboard');
            exit;
        }

        $data['title'] = 'Login - Prospektiv.id';
        $this->view('auth/login', $data);
    }

    public function login()
    {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $userModel = $this->model('User_model');
            $user = $userModel->getUserByEmail($email);

            if($user && password_verify($password, $user['password'])) {
                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];

                header('Location: ' . BASEURL . '/dashboard');
                exit;
            } else {
                $_SESSION['flash'] = 'Email atau password salah!';
                header('Location: ' . BASEURL . '/auth');
                exit;
            }
        } else {
            header('Location: ' . BASEURL . '/auth');
            exit;
        }
    }

    public function logout()
    {
        session_unset();
        session_destroy();
        header('Location: ' . BASEURL . '/auth');
        exit;
    }
}
