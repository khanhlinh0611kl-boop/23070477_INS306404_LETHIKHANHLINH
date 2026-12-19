<?php
?>
<div class="row justify-content-center"><div class="col-md-7 col-lg-6"><div class="card shadow-sm"><div class="card-body p-4">
<h1 class="h3 mb-3">Tạo tài khoản</h1>
<?php foreach (($errors ?? []) as $error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endforeach; ?>
<form method="post" action="?page=register"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="username" maxlength="50" required value="<?= e($old['username'] ?? '') ?>"></div>
<div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" maxlength="100" required value="<?= e($old['email'] ?? '') ?>"></div>
<div class="mb-3"><label class="form-label">Mật khẩu (ít nhất 8 ký tự)</label><input class="form-control" type="password" name="password" minlength="8" required></div>
<div class="mb-3"><label class="form-label">Xác nhận mật khẩu</label><input class="form-control" type="password" name="confirm_password" minlength="8" required></div>
<button class="btn btn-primary w-100">Đăng ký</button></form><p class="mt-3 mb-0 text-center">Đã có tài khoản? <a href="?page=login">Đăng nhập</a></p>
</div></div></div></div>
