<?php
class ProductController {

    public function index(): void {
        $products = (new Product())->getAll();
        require __DIR__ . '/../../templates/home.php';
    }

    public function admin(): void {
        $this->requireAdmin();
        require __DIR__ . '/../../templates/admin_panel.php';
    }

    public function add(): void {
        $this->requireAdmin();
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $price = (float)($_POST['price'] ?? 0);
            $desc  = trim($_POST['description'] ?? '');
            $img   = trim($_POST['image_url'] ?? '');

            if (empty($title)) {
                $message = '<div class="alert alert-danger">Заполните название!</div>';
            } else {
                (new Product())->create($title, $desc, $price, $img);
                $message = '<div class="alert alert-success">Товар успешно добавлен!</div>';
            }
        }

        require __DIR__ . '/../../templates/add_item.php';
    }

    private function requireAdmin(): void {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            die("ДОСТУП ЗАПРЕЩЁН. <a href='?page=login'>Войти</a>");
        }
    }
}
