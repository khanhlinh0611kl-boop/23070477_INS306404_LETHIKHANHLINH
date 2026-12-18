<?php
// Personal portfolio data (written in English per course guidelines)
$fullName = "Le Thi Khanh Linh";
$studentId = "23070477";
$roleTitle = "Multimedia & Web Development Student";
$bio = "I am an undergraduate student at VNU International School exploring web development and digital media. I enjoy turning clean ideas into responsive and practical web pages. Currently, I am building my foundation in HTML, CSS, and PHP.";
$avatarUrl = "481099794_686310900388442_6143003339756221666_n.jpg"; // 

// At least 2 education entries
$educationList = [
    [
        "institution" => "VNU International School",
        "period" => "2024 - Present",
        "detail" => "B.Sc. in Management Information Systems / Multimedia & Web"
    ],
    [
        "institution" => "Chu Van An High School",
        "period" => "2021 - 2024",
        "detail" => "High School Diploma with focus on mathematics and informatics"
    ]
];

// At least 4 technical skills with self-assessed proficiency
$skillsList = [
    ["name" => "HTML5 & Semantic Markup", "level" => "Intermediate"],
    ["name" => "CSS3 & Card Layouts", "level" => "Intermediate"],
    ["name" => "PHP Basics", "level" => "Beginner"],
    ["name" => "Git & GitHub", "level" => "Beginner"]
];

// At least 3 hobbies / interests
$hobbiesList = [
    "UI/UX & Web Design",
    "Photography & Video Editing",
    "Reading Tech Blogs",
    "Badminton"
];

// String concatenation & interpolation (at least 2 places required)
$greetingLine = "Hello, I'm " . $fullName . " (ID: " . $studentId . ").";
$pageTitle = "{$fullName} ({$studentId}) - Personal Portfolio";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f6fb;
            color: #1f2937;
            line-height: 1.6;
            padding: 24px;
        }

        .container {
            max-width: 820px;
            margin: 0 auto;
        }

        header.card {
            background: linear-gradient(135deg, #1d4ed8, #0f172a);
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .avatar {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #93c5fd;
            background-color: #334155;
        }

        .card {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 20px 24px;
            margin-bottom: 18px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
        }

        h1 {
            font-size: 1.75rem;
            color: #ffffff;
            margin-bottom: 4px;
        }

        h2 {
            font-size: 1.2rem;
            color: #1d4ed8;
            margin-bottom: 12px;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 6px;
        }

        ul {
            padding-left: 20px;
        }

        li {
            margin-bottom: 6px;
        }

        .badge {
            display: inline-block;
            background-color: #dbeafe;
            color: #1e40af;
            font-size: 0.85rem;
            padding: 2px 8px;
            border-radius: 999px;
            margin-left: 6px;
        }

        footer.card {
            text-align: center;
            font-size: 0.9rem;
            color: #4b5563;
        }
    </style>
</head>

<body>
    <div class="container">
        <header class="card">
            <img class="avatar" src="<?= htmlspecialchars($avatarUrl) ?>" alt="Avatar of <?= htmlspecialchars($fullName) ?>">
            <div>
                <h1><?= htmlspecialchars($fullName) ?></h1>
                <p><?= htmlspecialchars($roleTitle) ?></p>
                <p><?= htmlspecialchars($greetingLine) ?></p>
            </div>
        </header>

        <main>
            <section class="card">
                <h2>About Me</h2>
                <p><?= htmlspecialchars($bio) ?></p>
            </section>

            <section class="card">
                <h2>Education</h2>
                <ul>
                    <?php foreach ($educationList as $edu): ?>
                        <li>
                            <strong><?= htmlspecialchars($edu["institution"]) ?></strong>
                            (<?= htmlspecialchars($edu["period"]) ?>) — <?= htmlspecialchars($edu["detail"]) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <section class="card">
                <h2>Technical Skills</h2>
                <ul>
                    <?php foreach ($skillsList as $skill): ?>
                        <li>
                            <?= htmlspecialchars($skill["name"]) ?>
                            <span class="badge"><?= htmlspecialchars($skill["level"]) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <section class="card">
                <h2>Hobbies &amp; Interests</h2>
                <ul>
                    <?php foreach ($hobbiesList as $hobby): ?>
                        <li><?= htmlspecialchars($hobby) ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        </main>

        <footer class="card">
            <p>Last updated: <?= date('d M Y, H:i') ?></p>
        </footer>
    </div>
</body>

</html>
