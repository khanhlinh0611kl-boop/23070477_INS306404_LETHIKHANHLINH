<?php
?>
<div class="row justify-content-center"><div class="col-lg-7"><div class="card"><div class="card-body p-4">
<h1 class="h3">Hồ sơ cá nhân</h1>
<?php foreach (($errors ?? []) as $error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endforeach; ?>
<p><strong>Username:</strong> <?= e($user['username']) ?></p><p><strong>Ngày đăng ký:</strong> <?= e($user['created_at']) ?></p>
<form method="post" action="?page=profile"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required value="<?= e($old['email'] ?? $user['email']) ?>"></div>
<button class="btn btn-primary">Cập nhật email</button> <a class="btn btn-outline-secondary" href="?page=change-password">Đổi mật khẩu</a>
</form></div></div></div></div>
