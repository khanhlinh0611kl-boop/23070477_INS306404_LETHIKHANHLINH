<?php
?>
<div class="row justify-content-center"><div class="col-md-6 col-lg-5"><div class="card shadow-sm"><div class="card-body p-4">
<h1 class="h3 mb-3">Đăng nhập</h1>
<?php foreach (($errors ?? []) as $error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endforeach; ?>
<form method="post" action="?page=login"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="mb-3"><label class="form-label">Username hoặc email</label><input class="form-control" name="login" required value="<?= e($old['login'] ?? '') ?>"></div>
<div class="mb-3"><label class="form-label">Mật khẩu</label><input class="form-control" type="password" name="password" required></div>
<div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember_me" value="1" id="remember"><label class="form-check-label" for="remember">Remember me (30 ngày)</label></div>
<button class="btn btn-primary w-100">Đăng nhập</button></form><p class="mt-3 mb-0 text-center">Chưa có tài khoản? <a href="?page=register">Đăng ký</a></p>
</div></div></div></div>
