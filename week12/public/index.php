<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../app/core/helpers.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/models/CategoryModel.php';
require_once __DIR__ . '/../app/models/ProductModel.php';
require_once __DIR__ . '/../app/controllers/CategoryController.php';
require_once __DIR__ . '/../app/controllers/ProductController.php';

try {
    $db = Database::connection();
    $categoryController = new CategoryController(new CategoryModel($db));
    $productController = new ProductController(new ProductModel($db), new CategoryModel($db));
    $page = $_GET['page'] ?? 'products';
    $action = $_GET['action'] ?? 'index';
    $method = $_SERVER['REQUEST_METHOD'];

    if ($page === 'categories') {
        $routes = [
            'index'=>['GET','index'], 'create'=>['GET','create'], 'store'=>['POST','store'],
            'edit'=>['GET','edit'], 'update'=>['POST','update'], 'delete'=>['POST','delete']
        ];
        $controller = $categoryController;
    } else {
        $routes = [
            'index'=>['GET','index'], 'create'=>['GET','create'], 'store'=>['POST','store'],
            'show'=>['GET','show'], 'edit'=>['GET','edit'], 'update'=>['POST','update'], 'delete'=>['POST','delete']
        ];
        $controller = $productController;
    }
    if (!isset($routes[$action]) || $routes[$action][0] !== $method) {
        http_response_code(404); exit('Không tìm thấy trang hoặc phương thức không hợp lệ.');
    }
    $controller->{$routes[$action][1]}();
} catch (PDOException $e) {
    http_response_code(500);
    echo '<h2>Lỗi kết nối cơ sở dữ liệu</h2><p>Hãy kiểm tra config/database.php và chạy sql/schema.sql.</p>';
    if (getenv('APP_DEBUG')) echo '<pre>' . e($e->getMessage()) . '</pre>';
}
