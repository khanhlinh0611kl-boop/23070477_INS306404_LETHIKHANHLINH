<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'Product Management System') ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="public/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
 <div class="container"><a class="navbar-brand fw-bold" href="?page=products">Product Admin</a>
 <div class="navbar-nav"><a class="nav-link" href="?page=products">Sản phẩm</a><a class="nav-link" href="?page=categories">Danh mục</a></div>
 </div>
</nav>
<main class="container py-4">
 <?php if ($m=flash('success')): ?><div class="alert alert-success"><?= e($m) ?></div><?php endif; ?>
 <?php if ($m=flash('error')): ?><div class="alert alert-danger"><?= e($m) ?></div><?php endif; ?>
 <?php require $viewFile; ?>
</main>
<footer class="text-center text-secondary py-4"><small>Product Management System · INS3064</small></footer>
</body></html>
