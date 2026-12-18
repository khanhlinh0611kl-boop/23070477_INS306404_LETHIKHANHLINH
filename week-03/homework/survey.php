<?php
session_start();

// Guard: require registration session data
if (empty($_SESSION['registration'])) {
    header('Location: register.php');
    exit;
}

$languages = ['PHP', 'JavaScript', 'Python', 'Java', 'C++', 'Other'];
$levels = ['Beginner', 'Intermediate', 'Advanced'];
$interestsList = [
    'Web Development',
    'Mobile Apps',
    'Data Science',
    'Cybersecurity',
    'AI / Machine Learning',
];

$errors = [];
$language = $_SESSION['survey']['language'] ?? 'PHP';
$experience = $_SESSION['survey']['experience'] ?? '';
$interests = $_SESSION['survey']['interests'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $language   = $_POST['language'] ?? '';
    $experience = $_POST['experience'] ?? '';
    $interests  = isset($_POST['interests']) && is_array($_POST['interests'])
        ? array_values(array_intersect($_POST['interests'], $interestsList))
        : [];

    if (!in_array($language, $languages, true)) {
        $errors['language'] = 'Please select a valid programming language.';
    }
    if (!in_array($experience, $levels, true)) {
        $errors['experience'] = 'Please select your experience level.';
    }
    if (count($interests) < 1) {
        $errors['interests'] = 'Please select at least one interest.';
    }

    if (empty($errors)) {
        $_SESSION['survey'] = [
            'language'   => $language,
            'experience' => $experience,
            'interests'  => $interests,
        ];

        header('Location: summary.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survey - Multi-Page App</title>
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
            margin-bottom: 18px;
        }

        label.title {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
        }

        select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
            background: #fff;
        }

        .option-list label {
            display: block;
            margin-bottom: 6px;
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
        <h1>Developer Survey</h1>
        <div class="step">Step 2 of 3 — Preferences (User: <?= htmlspecialchars($_SESSION['registration']['full_name'], ENT_QUOTES, 'UTF-8') ?>)</div>

        <form method="post" action="survey.php" novalidate>
            <div class="field">
                <label class="title" for="language">Favorite Programming Language</label>
                <select id="language" name="language">
                    <?php foreach ($languages as $lang): ?>
                        <option value="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>" <?= $language === $lang ? 'selected' : '' ?>>
                            <?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['language'])): ?><span class="error"><?= htmlspecialchars($errors['language'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
            </div>

            <div class="field">
                <span class="title">Experience Level</span>
                <div class="option-list">
                    <?php foreach ($levels as $level): ?>
                        <label>
                            <input type="radio" name="experience" value="<?= $level ?>" <?= $experience === $level ? 'checked' : '' ?>>
                            <?= $level ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['experience'])): ?><span class="error"><?= htmlspecialchars($errors['experience'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
            </div>

            <div class="field">
                <span class="title">Interests (select at least one)</span>
                <div class="option-list">
                    <?php foreach ($interestsList as $item): ?>
                        <label>
                            <input type="checkbox" name="interests[]" value="<?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?>" <?= in_array($item, $interests, true) ? 'checked' : '' ?>>
                            <?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['interests'])): ?><span class="error"><?= htmlspecialchars($errors['interests'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
            </div>

            <button type="submit">View Summary</button>
        </form>
    </div>
</body>

</html>