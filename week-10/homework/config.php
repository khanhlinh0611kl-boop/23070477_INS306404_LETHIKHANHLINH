<?php


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DB_HOST', 'localhost');
define('DB_NAME', 'contact_manager');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

$dsn = sprintf(
    'mysql:host=%s;dbname=%s;charset=%s',
    DB_HOST,
    DB_NAME,
    DB_CHARSET
);

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    die('Database connection failed: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}

const CONTACT_GROUPS = ['Gia đình', 'Bạn bè', 'Cơ quan', 'Khác', 'Chung'];

function set_flash(string $type, string $message): void
{
    $_SESSION['message_type'] = $type;
    $_SESSION['message']      = $message;
}

function render_header(string $title): void
{
    $message     = $_SESSION['message'] ?? null;
    $messageType = $_SESSION['message_type'] ?? 'success';
    unset($_SESSION['message'], $_SESSION['message_type']);

    $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $safeClass = in_array($messageType, ['success', 'error', 'warning'], true) ? $messageType : 'success';
?>
    <!DOCTYPE html>
    <html lang="vi">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= $safeTitle ?> - Contact Manager</title>
        <link rel="stylesheet" href="style.css">
    </head>

    <body>
        <header class="site-header">
            <div class="container header-inner">
                <a href="index.php" class="brand">Quản lý liên hệ</a>
                <nav class="nav">
                    <a href="index.php">Danh sách</a>
                    <a href="add.php" class="btn btn-primary">+ Thêm liên hệ mới</a>
                </nav>
            </div>
        </header>
        <main class="container main-content">
            <?php if ($message !== null): ?>
                <div class="alert alert-<?= $safeClass ?>">
                    <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>
        <?php
    }

    function render_footer(): void
    {
        ?>
        </main>
        <footer class="site-footer">
            <div class="container">
                <p>INS3064 Contact Manager (PDO) — Lê Thị Khánh Linh (23070477)</p>
            </div>
        </footer>
    </body>

    </html>
<?php
    }
