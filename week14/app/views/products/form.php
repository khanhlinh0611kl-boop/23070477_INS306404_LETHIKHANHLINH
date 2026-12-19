<?php $editing=!empty($product); $old=$old ?? []; ?>
<h1 class="h3 mb-3"><?= $editing?'Chỉnh sửa sản phẩm':'Thêm sản phẩm' ?></h1>
<?php foreach(($errors ?? []) as $error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endforeach; ?>
<form class="card card-body form-card" method="post" enctype="multipart/form-data" action="?page=products&action=<?= $editing?'update':'store' ?>">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><?php if($editing): ?><input type="hidden" name="id" value="<?= (int)$product['id'] ?>"><?php endif; ?>
<div class="mb-3"><label class="form-label">Tên sản phẩm *</label><input class="form-control" name="name" maxlength="200" required value="<?= e($old['name'] ?? $product['name'] ?? '') ?>"></div>
<div class="mb-3"><label class="form-label">Mô tả</label><textarea class="form-control" name="description" rows="4"><?= e($old['description'] ?? $product['description'] ?? '') ?></textarea></div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Giá (VND) *</label><input class="form-control" type="number" min="0" step="0.01" name="price" required value="<?= e($old['price'] ?? $product['price'] ?? '') ?>"></div>
<div class="col-md-6 mb-3"><label class="form-label">Danh mục</label><select class="form-select" name="category_id"><option value="0">Chưa phân loại</option><?php foreach($categories as $c): $selected=(int)($old['category_id'] ?? $product['category_id'] ?? 0)===(int)$c['id']; ?><option value="<?= (int)$c['id'] ?>" <?= $selected?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div></div>
<div class="mb-3"><label class="form-label">Ảnh sản phẩm (JPEG, PNG, GIF · tối đa 2 MB)</label><input class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,.gif,image/jpeg,image/png,image/gif"><?php if($editing && $product['image']): ?><div class="mt-2"><img class="current-image" src="public/uploads/<?= e(basename($product['image'])) ?>" alt="Ảnh hiện tại"><small class="d-block text-secondary">Để trống nếu không muốn thay ảnh.</small></div><?php endif; ?></div>
<div><button class="btn btn-primary">Lưu sản phẩm</button> <a class="btn btn-outline-secondary" href="?page=products">Hủy</a></div>
</form>
