<?php

class Articles extends Controller {
    public function __construct()
    {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/auth');
            exit;
        }
    }

    public function index()
    {
        $data['title'] = 'Articles - Prospektiv.id';
        $data['articles'] = $this->model('Article_model')->getAllArticles();
        $this->view('articles/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Create Article - Prospektiv.id';
        $data['categories'] = $this->model('Category_model')->getAllCategories();
        $this->view('articles/create', $data);
    }

    public function store()
    {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $author_id = $_SESSION['user_id'];
            
            // Handle image upload
            $_POST['featured_image'] = $this->uploadImage();
            
            $article_id = $this->model('Article_model')->addArticle($_POST, $author_id);
            if($article_id) {
                $_SESSION['flash'] = 'Artikel berhasil dibuat. Silakan tambahkan section.';
                // Redirect to edit page to add sections and sources
                header('Location: ' . BASEURL . '/articles/edit/' . $article_id);
                exit;
            } else {
                $_SESSION['flash'] = 'Artikel gagal ditambahkan.';
                header('Location: ' . BASEURL . '/articles');
                exit;
            }
        }
    }

    public function delete($id)
    {
        if($this->model('Article_model')->deleteArticle($id) > 0) {
            $_SESSION['flash'] = 'Artikel berhasil dihapus.';
        }
        header('Location: ' . BASEURL . '/articles');
        exit;
    }
    public function edit($id)
    {
        $data['title'] = 'Edit Article - Prospektiv.id';
        $data['article'] = $this->model('Article_model')->getArticleById($id);
        $data['categories'] = $this->model('Category_model')->getAllCategories();
        $data['sections'] = $this->model('Section_model')->getSectionsByArticle($id);
        $data['sources'] = $this->model('Source_model')->getSourcesByArticle($id);
        
        $this->view('articles/edit', $data);
    }

    public function update()
    {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Handle image upload
            $uploaded_image = $this->uploadImage();
            if($uploaded_image) {
                $_POST['featured_image'] = $uploaded_image;
            }

            if($this->model('Article_model')->updateArticle($_POST) >= 0) {
                $_SESSION['flash'] = 'Artikel berhasil diupdate.';
            } else {
                $_SESSION['flash'] = 'Artikel gagal diupdate.';
            }
            header('Location: ' . BASEURL . '/articles/edit/' . $_POST['id']);
            exit;
        }
    }

    private function uploadImage()
    {
        if(isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
            $tmp_name = $_FILES['featured_image']['tmp_name'];
            $name = time() . '_' . basename($_FILES['featured_image']['name']);
            // Replace spaces and special characters
            $name = preg_replace("/[^a-zA-Z0-9._-]/", "_", $name);
            
            // Use absolute path based on controller directory
            $destination = __DIR__ . '/../../public/img/uploads/' . $name;
            
            if(move_uploaded_file($tmp_name, $destination)) {
                return 'img/uploads/' . $name;
            }
        }
        return null;
    }

    // SECTION MANAGEMENT
    public function storeSection()
    {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->model('Section_model')->addSection($_POST);
            $_SESSION['flash'] = 'Section berhasil ditambahkan.';
            header('Location: ' . BASEURL . '/articles/edit/' . $_POST['article_id']);
            exit;
        }
    }

    public function updateSection()
    {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->model('Section_model')->updateSection($_POST);
            $_SESSION['flash'] = 'Section berhasil diupdate.';
            header('Location: ' . BASEURL . '/articles/edit/' . $_POST['article_id']);
            exit;
        }
    }

    public function deleteSection($id, $article_id)
    {
        $this->model('Section_model')->deleteSection($id);
        $_SESSION['flash'] = 'Section berhasil dihapus.';
        header('Location: ' . BASEURL . '/articles/edit/' . $article_id);
        exit;
    }

    // SOURCE MANAGEMENT
    public function storeSource()
    {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->model('Source_model')->addSource($_POST);
            $_SESSION['flash'] = 'Sumber kredibel berhasil ditambahkan.';
            header('Location: ' . BASEURL . '/articles/edit/' . $_POST['article_id']);
            exit;
        }
    }

    public function deleteSource($id, $article_id)
    {
        $this->model('Source_model')->deleteSource($id);
        $_SESSION['flash'] = 'Sumber kredibel berhasil dihapus.';
        header('Location: ' . BASEURL . '/articles/edit/' . $article_id);
        exit;
    }

    // JSON IMPORT FEATURE
    public function import()
    {
        $data['title'] = 'JSON Import - Prospektiv.id';
        $this->view('articles/import', $data);
    }

    public function validateImport()
    {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);
            $report = [];
            $fatal = false;

            if(json_last_error() !== JSON_ERROR_NONE) {
                echo json_encode(['report' => [['status' => 'error', 'message' => 'Format JSON tidak valid.', 'fatal' => true]]]);
                exit;
            }

            if(empty($data['title']) || empty($data['category_id'])) {
                $report[] = ['status' => 'error', 'message' => 'Data wajib (title atau category_id) tidak ditemukan.', 'fatal' => true];
                $fatal = true;
            } else {
                $report[] = ['status' => 'success', 'message' => 'Syntax JSON dan field wajib OK.'];
            }

            // Ping Image URL
            if(!empty($data['featured_image_url'])) {
                $headers = @get_headers($data['featured_image_url'], 1);
                if(!$headers || strpos($headers[0], '200') === false) {
                    $report[] = ['status' => 'warning', 'message' => 'URL Gambar tidak dapat diakses (Bukan 200 OK).'];
                } else {
                    $size = isset($headers['Content-Length']) ? $headers['Content-Length'] : 0;
                    if(is_array($size)) $size = end($size);
                    
                    $type = isset($headers['Content-Type']) ? $headers['Content-Type'] : '';
                    if(is_array($type)) $type = end($type);
                    
                    $validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
                    
                    if(!in_array(strtolower($type), $validTypes)) {
                        $report[] = ['status' => 'warning', 'message' => 'Format gambar tidak didukung: ' . $type . '. Harus JPG, PNG, atau WEBP.'];
                    } else if((int)$size > 1048576) { // 1MB
                        $report[] = ['status' => 'warning', 'message' => 'Ukuran Gambar melebihi 1MB (' . round($size / 1024 / 1024, 2) . 'MB).'];
                    } else {
                        $report[] = ['status' => 'success', 'message' => 'URL Gambar valid (Format & Size OK).'];
                    }
                }
            } else {
                $report[] = ['status' => 'warning', 'message' => 'Tidak ada featured_image_url. Artikel akan tanpa gambar utama.'];
            }

            // Sections Check
            if(!empty($data['sections']) && is_array($data['sections'])) {
                $report[] = ['status' => 'success', 'message' => count($data['sections']) . ' Section ditemukan.'];
            } else {
                $report[] = ['status' => 'warning', 'message' => 'Tidak ada sections ditemukan.'];
            }

            echo json_encode(['report' => $report, 'fatal' => $fatal]);
            exit;
        }
    }

    public function processImport()
    {
        if($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['json_data'])) {
            $data = json_decode($_POST['json_data'], true);
            $data['author_id'] = $_SESSION['user_id'];
            
            // Handle image download
            $data['featured_image'] = null;
            if(!empty($data['featured_image_url'])) {
                $imgData = @file_get_contents($data['featured_image_url']);
                if($imgData) {
                    $name = time() . '_' . basename(parse_url($data['featured_image_url'], PHP_URL_PATH));
                    $name = preg_replace("/[^a-zA-Z0-9._-]/", "_", $name);
                    $destination = __DIR__ . '/../../public/img/uploads/' . $name;
                    if(file_put_contents($destination, $imgData)) {
                        $data['featured_image'] = 'img/uploads/' . $name;
                    }
                }
            }

            $success = $this->model('Article_model')->importFullArticle($data);
            
            if($success) {
                $_SESSION['flash'] = 'Artikel berhasil di-import.';
            } else {
                $_SESSION['flash'] = 'Gagal import artikel (Transaction Failed).';
            }
            header('Location: ' . BASEURL . '/articles');
            exit;
        }
    }
}
