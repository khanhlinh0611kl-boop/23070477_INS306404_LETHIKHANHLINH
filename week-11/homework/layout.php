<?php
$safeTitle = htmlspecialchars($title ?? 'Contact Manager', ENT_QUOTES, 'UTF-8');
$safeType  = in_array($flashType ?? 'success', ['success', 'error', 'warning'], true) ? $flashType : 'success';
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $safeTitle ?> - Contact Manager</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="index.php?route=/" class="brand">Quản lý liên hệ</a>
            <nav class="nav">
                <a href="index.php?route=/">Danh sách</a>
                <a href="index.php?route=/create" class="btn btn-primary">+ Thêm liên hệ mới</a>
            </nav>
        </div>
    </header>
    <main class="container main-content">
        <?php if (!empty($flashMessage)): ?>
            <div class="alert alert-<?= $safeType ?>">
                <?= htmlspecialchars($flashMessage, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>
        <?php require $viewPath; ?>
    </main>
    <footer class="site-footer">
        <div class="container">
            <p>INS3064 Contact Manager (MVC + PDO) — Lê Thị Khánh Linh (23070477)</p>
        </div>
    </footer>
</body>

</html>