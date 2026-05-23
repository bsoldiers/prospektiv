<?php

class Settings extends Controller {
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
        $data['title'] = 'Global Settings - Prospektiv.id';
        $data['settings'] = $this->model('Setting_model')->getAllSettings();
        $this->view('settings/index', $data);
    }

    public function update()
    {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $settingModel = $this->model('Setting_model');
            $updated = false;
            
            foreach($_POST as $key => $value) {
                $settingModel->updateSetting($key, $value);
                $updated = true; // Simple approach
            }
            
            $_SESSION['flash'] = 'Pengaturan berhasil diperbarui.';
            header('Location: ' . BASEURL . '/settings');
            exit;
        }
    }
}
