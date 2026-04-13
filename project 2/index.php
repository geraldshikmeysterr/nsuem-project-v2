<?php
session_start();

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/src/Models/User.php';
require_once __DIR__ . '/src/Models/Product.php';
require_once __DIR__ . '/src/Controllers/AuthController.php';
require_once __DIR__ . '/src/Controllers/ProductController.php';

function h(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
        (new ProductController())->index();
        break;
    case 'login':
        (new AuthController())->login();
        break;
    case 'register':
        (new AuthController())->register();
        break;
    case 'logout':
        (new AuthController())->logout();
        break;
    case 'admin':
        (new ProductController())->admin();
        break;
    case 'add_item':
        (new ProductController())->add();
        break;
    default:
        http_response_code(404);
        echo "Страница не найдена.";
}
