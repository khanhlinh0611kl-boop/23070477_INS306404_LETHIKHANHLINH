<?php
session_start();

$errors = [];
$formData = [
    'full_name' => '',
    'email'     => '',
    'age'       => '',
    'gender'    => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData['full_name'] = trim($_POST['full_name'] ?? '');
    $formData['email']     = trim($_POST['email'] ?? '');
    $password              = $_POST['password'] ?? '';
    $confirmPassword       = $_POST['confirm_password'] ?? '';
    $formData['age']       = trim($_POST['age'] ?? '');
    $formData['gender']    = $_POST['gender'] ?? '';

    // Validate full name
    if ($formData['full_name'] === '') {
        $errors['full_name'] = 'Full name is required.';
    }

    // Validate email
    if ($formData['email'] === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Validate password & confirmation
    if (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters.';
    }
    if ($confirmPassword !== $password || $confirmPassword === '') {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    // Validate age (10 to 100)
    $ageValue = filter_var($formData['age'], FILTER_VALIDATE_INT);
    if ($formData['age'] === '' || $ageValue === false || $ageValue < 10 || $ageValue > 100) {
        $errors['age'] = 'Age must be a whole number between 10 and 100.';
    }

    // Validate gender
    $allowedGenders = ['Male', 'Female', 'Other'];
    if (!in_array($formData['gender'], $allowedGenders, true)) {
        $errors['gender'] = 'Please select a gender.';
    }

    if (empty($errors)) {
        $_SESSION['registration'] = [
            'full_name' => $formData['full_name'],
            'email'     => $formData['email'],
            'age'       => (int) $ageValue,
            'gender'    => $formData['gender'],
        ];
        unset($_SESSION['survey']);

        header('Location: survey.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration - Multi-Page App</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #1f2937;
            margin: 0;
            padding: 32px 16px;
        }

        .container {
            max-width: 560px;
            margin: 0 auto;
            background: #fff;
            padding: 28px;
            border-radius: 10px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
        }

        h1 {
            margin-top: 0;
            font-size: 24px;
        }

        .step {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .field {
            margin-bottom: 16px;
        }

        label.title {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"] {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
        }

        .radio-group label {
            margin-right: 16px;
            font-weight: normal;
        }

        .error {
            color: #b91c1c;
            font-size: 13px;
            margin-top: 4px;
            display: block;
        }

        button {
            background: #2563eb;
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Account Registration</h1>
        <div class="step">Step 1 of 3 — Personal Details</div>

        <form method="post" action="register.php" novalidate>
            <div class="field">
                <label class="title" for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($formData['full_name'], ENT_QUOTES, 'UTF-8') ?>" required>
                <?php if (isset($errors['full_name'])): ?><span class="error"><?= htmlspecialchars($errors['full_name'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
            </div>

            <div class="field">
                <label class="title" for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($formData['email'], ENT_QUOTES, 'UTF-8') ?>" required>
                <?php if (isset($errors['email'])): ?><span class="error"><?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
            </div>

            <div class="field">
                <label class="title" for="password">Password</label>
                <input type="password" id="password" name="password" minlength="6" required>
                <?php if (isset($errors['password'])): ?><span class="error"><?= htmlspecialchars($errors['password'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
            </div>

            <div class="field">
                <label class="title" for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" minlength="6" required>
                <?php if (isset($errors['confirm_password'])): ?><span class="error"><?= htmlspecialchars($errors['confirm_password'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
            </div>

            <div class="field">
                <label class="title" for="age">Age</label>
                <input type="number" id="age" name="age" min="10" max="100" value="<?= htmlspecialchars($formData['age'], ENT_QUOTES, 'UTF-8') ?>" required>
                <?php if (isset($errors['age'])): ?><span class="error"><?= htmlspecialchars($errors['age'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
            </div>

            <div class="field">
                <span class="title">Gender</span>
                <div class="radio-group">
                    <?php foreach (['Male', 'Female', 'Other'] as $gender): ?>
                        <label>
                            <input type="radio" name="gender" value="<?= $gender ?>" <?= $formData['gender'] === $gender ? 'checked' : '' ?>>
                            <?= $gender ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['gender'])): ?><span class="error"><?= htmlspecialchars($errors['gender'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
            </div>

            <button type="submit">Continue to Survey</button>
        </form>
    </div>
</body>

</html>
