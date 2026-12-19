<?php
require_once __DIR__ . '/config.php';

$errors = [];
$name   = '';
$email  = '';
$phone  = '';
$group  = 'Chung';
$notes  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim((string) (filter_input(INPUT_POST, 'name', FILTER_UNSAFE_RAW) ?? ''));
    $email = trim((string) (filter_input(INPUT_POST, 'email', FILTER_UNSAFE_RAW) ?? ''));
    $phone = trim((string) (filter_input(INPUT_POST, 'phone', FILTER_UNSAFE_RAW) ?? ''));
    $group = trim((string) (filter_input(INPUT_POST, 'group_name', FILTER_UNSAFE_RAW) ?? 'Chung'));
    $notes = trim((string) (filter_input(INPUT_POST, 'notes', FILTER_UNSAFE_RAW) ?? ''));

    if ($name === '') {
        $errors[] = 'Tên không được để trống.';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email không hợp lệ.';
    }

    if (!in_array($group, CONTACT_GROUPS, true)) {
        $group = 'Chung';
    }

    if (empty($errors)) {
        $check = $pdo->prepare('SELECT id FROM contacts WHERE email = :email LIMIT 1');
        $check->execute([':email' => $email]);
        if ($check->fetch()) {
            $errors[] = 'Địa chỉ email đã tồn tại trong hệ thống.';
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            'INSERT INTO contacts (name, email, phone, group_name, notes)
             VALUES (:name, :email, :phone, :group_name, :notes)'
        );
        $stmt->execute([
            ':name'       => $name,
            ':email'      => $email,
            ':phone'      => $phone !== '' ? $phone : null,
            ':group_name' => $group,
            ':notes'      => $notes !== '' ? $notes : null,
        ]);

        set_flash('success', 'Đã thêm liên hệ thành công!');
        header('Location: index.php');
        exit;
    }
}

render_header('Thêm liên hệ mới');
?>
<div class="card">
    <h1>Thêm liên hệ mới</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error" style="margin-top:12px;">
            <ul style="padding-left:18px;">
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="add.php" style="margin-top:14px;">
        <div class="form-group">
            <label for="name">Tên *</label>
            <input type="text" id="name" name="name" required value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" required value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-group">
            <label for="phone">Số điện thoại</label>
            <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-group">
            <label for="group_name">Nhóm</label>
            <select id="group_name" name="group_name">
                <?php foreach (CONTACT_GROUPS as $g): ?>
                    <option value="<?= htmlspecialchars($g, ENT_QUOTES, 'UTF-8') ?>" <?= $group === $g ? 'selected' : '' ?>>
                        <?= htmlspecialchars($g, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="notes">Ghi chú</label>
            <textarea id="notes" name="notes" rows="4"><?= htmlspecialchars($notes, ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Lưu liên hệ</button>
            <a href="index.php" class="btn btn-secondary">Hủy</a>
        </div>
    </form>
</div>
<?php render_footer(); ?>
