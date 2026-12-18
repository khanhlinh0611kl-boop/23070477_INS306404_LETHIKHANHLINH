<?php
session_start();

// Guard: require both registration and survey session data
if (empty($_SESSION['registration']) || empty($_SESSION['survey'])) {
    header('Location: register.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['restart'])) {
    session_unset();
    session_destroy();
    header('Location: register.php');
    exit;
}

$reg = $_SESSION['registration'];
$survey = $_SESSION['survey'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Summary - Multi-Page App</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #1f2937;
            margin: 0;
            padding: 32px 16px;
        }

        .container {
            max-width: 600px;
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

        .thanks {
            background: #ecfdf5;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #e5e7eb;
            padding: 10px 12px;
            text-align: left;
        }

        th {
            width: 36%;
            background: #f9fafb;
        }

        button {
            background: #dc2626;
            color: #fff;
            border: none;
            padding: 11px 18px;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
        }

        button:hover {
            background: #b91c1c;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Submission Summary</h1>
        <div class="thanks">Thank you, <?= htmlspecialchars($reg['full_name'], ENT_QUOTES, 'UTF-8') ?>! Your registration and survey have been recorded.</div>

        <table>
            <tr>
                <th>Full Name</th>
                <td><?= htmlspecialchars($reg['full_name'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?= htmlspecialchars($reg['email'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
                <th>Age</th>
                <td><?= htmlspecialchars((string) $reg['age'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
                <th>Gender</th>
                <td><?= htmlspecialchars($reg['gender'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
                <th>Favorite Language</th>
                <td><?= htmlspecialchars($survey['language'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
                <th>Experience Level</th>
                <td><?= htmlspecialchars($survey['experience'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
                <th>Interests</th>
                <td><?= htmlspecialchars(implode(', ', $survey['interests']), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
        </table>

        <form method="post" action="summary.php">
            <button type="submit" name="restart" value="1">Start Over</button>
        </form>
    </div>
</body>

</html>