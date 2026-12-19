<?php $editing = !empty($category); $old = $old ?? []; ?>
<h1 class="h3 mb-3"><?= $editing ? 'Chỉnh sửa danh mục' : 'Thêm danh mục' ?></h1>
<?php foreach (($errors ?? []) as $error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endforeach; ?>
<form class="card card-body form-card" method="post" action="?page=categories&action=<?= $editing ? 'update' : 'store' ?>">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><?php if ($editing): ?><input type="hidden" name="id" value="<?= (int)$category['id'] ?>"><?php endif; ?>
<div class="mb-3"><label class="form-label">Tên danh mục *</label><input class="form-control" name="name" maxlength="100" required value="<?= e($old['name'] ?? $category['name'] ?? '') ?>"></div>
<div class="mb-3"><label class="form-label">Mô tả</label><textarea class="form-control" name="description" rows="4"><?= e($old['description'] ?? $category['description'] ?? '') ?></textarea></div>
<div><button class="btn btn-primary">Lưu danh mục</button> <a class="btn btn-outline-secondary" href="?page=categories">Hủy</a></div>
</form>
