<?php
?>
<div class="row justify-content-center"><div class="col-md-7 col-lg-6"><div class="card"><div class="card-body p-4">
<h1 class="h3">Đổi mật khẩu</h1>
<?php foreach (($errors ?? []) as $error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endforeach; ?>
<form method="post" action="?page=change-password"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="mb-3"><label class="form-label">Mật khẩu hiện tại</label><input class="form-control" type="password" name="current_password" required></div>
<div class="mb-3"><label class="form-label">Mật khẩu mới</label><input class="form-control" type="password" name="new_password" minlength="8" required></div>
<div class="mb-3"><label class="form-label">Xác nhận mật khẩu mới</label><input class="form-control" type="password" name="confirm_password" minlength="8" required></div>
<button class="btn btn-primary">Lưu mật khẩu mới</button> <a class="btn btn-outline-secondary" href="?page=profile">Quay lại</a>
</form></div></div></div></div>
