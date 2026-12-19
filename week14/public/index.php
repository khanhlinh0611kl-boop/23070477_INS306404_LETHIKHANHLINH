<?php
declare(strict_types=1);
$secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>$secure,'httponly'=>true,'samesite'=>'Lax']);
session_start();

require_once __DIR__ . '/../app/core/Security.php';
Security::sendHeaders();
// Expire idle sessions after 30 minutes.
if (isset($_SESSION['LAST_ACTIVITY']) && time() - (int)$_SESSION['LAST_ACTIVITY'] > 1800) {
    $_SESSION = []; session_regenerate_id(true);
}
$_SESSION['LAST_ACTIVITY'] = time();

require_once __DIR__ . '/../app/core/helpers.php';
require_once __DIR__ . '/../app/core/Csrf.php';
require_once __DIR__ . '/../app/core/RateLimiter.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/models/UserModel.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/models/CategoryModel.php';
require_once __DIR__ . '/../app/models/ProductModel.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/UserController.php';
require_once __DIR__ . '/../app/controllers/CategoryController.php';
require_once __DIR__ . '/../app/controllers/ProductController.php';

try {
    $db=Database::connection();
    $users=new UserModel($db); Auth::configure($users); Auth::validateRememberMe();
    $rateLimiter=new RateLimiter();
    $page=$_GET['page'] ?? 'products'; $action=$_GET['action'] ?? 'index';
    $method=$_SERVER['REQUEST_METHOD'];

    $publicPages=['login','register'];
    if (!Auth::check() && !in_array($page,$publicPages,true)) redirect('?page=login');
    if (Auth::check() && in_array($page,$publicPages,true)) redirect('?page=products');

    if ($page==='login') { (new AuthController($users,$rateLimiter))->login(); exit; }
    if ($page==='register') { (new AuthController($users,$rateLimiter))->register(); exit; }
    if ($page==='logout' && $method==='POST') { (new AuthController($users))->logout(); exit; }
    if ($page==='profile') { (new UserController($users))->profile(); exit; }
    if ($page==='change-password') { (new UserController($users))->changePassword(); exit; }

    $categoryModel=new CategoryModel($db);
    $productModel=new ProductModel($db);
    $categoryController=new CategoryController($categoryModel);
    $productController=new ProductController($productModel,$categoryModel);

    if ($page==='categories') {
        $routes=['index'=>['GET','index'],'create'=>['GET','create'],'store'=>['POST','store'],
            'edit'=>['GET','edit'],'update'=>['POST','update'],'delete'=>['POST','delete']];
        $controller=$categoryController;
    } else {
        $routes=['index'=>['GET','index'],'create'=>['GET','create'],'store'=>['POST','store'],
            'show'=>['GET','show'],'edit'=>['GET','edit'],'update'=>['POST','update'],'delete'=>['POST','delete']];
        $controller=$productController; $page='products';
    }
    if (!isset($routes[$action]) || $routes[$action][0]!==$method) {
        http_response_code(404); exit('Không tìm thấy trang hoặc phương thức không hợp lệ.');
    }
    $controller->{$routes[$action][1]}();
} catch (PDOException $e) {
    http_response_code(500);
    echo '<h2>Lỗi kết nối cơ sở dữ liệu</h2><p>Hãy kiểm tra config/database.php và chạy sql/schema.sql.</p>';
    if (getenv('APP_DEBUG')) echo '<pre>'.e($e->getMessage()).'</pre>';
}
