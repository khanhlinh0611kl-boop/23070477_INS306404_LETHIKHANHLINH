<?php
require_once __DIR__ . '/config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    set_flash('error', 'ID liên hệ không hợp lệ.');
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if (!$postId || $postId !== $id) {
        set_flash('error', 'Yêu cầu xóa không hợp lệ.');
        header('Location: index.php');
        exit;
    }

    $del = $pdo->prepare('DELETE FROM contacts WHERE id = :id');
    $del->execute([':id' => $id]);

    if ($del->rowCount() > 0) {
        set_flash('success', 'Đã xóa liên hệ thành công!');
    } else {
        set_flash('error', 'Không tìm thấy liên hệ để xóa.');
    }

    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, name, email, phone, group_name FROM contacts WHERE id = :id');
$stmt->execute([':id' => $id]);
$contact = $stmt->fetch();

if (!$contact) {
    render_header('Không tìm thấy liên hệ');
?>
    <div class="card">
        <div class="alert alert-error">Không tìm thấy liên hệ</div>
        <a href="index.php" class="btn btn-secondary">Quay lại danh sách</a>
    </div>
<?php
    render_footer();
    exit;
}

render_header('Xác nhận xóa liên hệ');
?>
<div class="card">
    <h1>Xác nhận xóa liên hệ</h1>
    <div class="confirm-box">
        <p><strong>Bạn có chắc chắn muốn xóa liên hệ này không?</strong></p>
        <p style="margin-top:8px;">Tên: <?= htmlspecialchars($contact['name'], ENT_QUOTES, 'UTF-8') ?></p>
        <p>Email: <?= htmlspecialchars($contact['email'], ENT_QUOTES, 'UTF-8') ?></p>
        <p>Số điện thoại: <?= htmlspecialchars((string) ($contact['phone'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
        <p>Nhóm: <?= htmlspecialchars($contact['group_name'], ENT_QUOTES, 'UTF-8') ?></p>
    </div>

    <form method="POST" action="delete.php?id=<?= (int) $contact['id'] ?>">
        <input type="hidden" name="id" value="<?= (int) $contact['id'] ?>">
        <div class="form-actions">
            <button type="submit" class="btn btn-danger">Xác nhận xóa</button>
            <a href="index.php" class="btn btn-secondary">Hủy</a>
        </div>
    </form>
</div>
<?php render_footer(); ?>