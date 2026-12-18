<?php
declare(strict_types=1);

// Sample student dataset (associative array with indexed score arrays)
$students = [
    [
        'name'   => 'Alice Nguyen',
        'scores' => [85, 92, 78, 90],
    ],
    [
        'name'   => 'Bob Tran',
        'scores' => [70, 65, 80, 72],
    ],
    [
        'name'   => 'Charlie Le',
        'scores' => [100, 100, 100, 100], // Edge case: all 100s
    ],
    [
        'name'   => 'Diana Pham',
        'scores' => [0, 0, 0, 0], // Edge case: all 0s
    ],
    [
        'name'   => 'Ethan Hoang',
        'scores' => [88, 88, 88, 88], // Edge case: all identical scores
    ],
    [
        'name'   => 'Fiona Vu',
        'scores' => [90, 90, 90, 90], // Boundary case: exact 90 -> A
    ],
];

/**
 * Calculate the arithmetic average of a non-empty array of numeric scores.
 *
 * @param array<int, int|float> $scores
 */
function calculateAverage(array $scores): float
{
    if (empty($scores)) {
        return 0.0;
    }

    $sum = 0.0;
    $count = count($scores);

    // Use a for loop as required by the technical specification
    for ($i = 0; $i < $count; $i++) {
        $score = (float) $scores[$i];
        if ($score < 0.0) {
            $score = 0.0;
        } elseif ($score > 100.0) {
            $score = 100.0;
        }
        $sum += $score;
    }

    return round($sum / $count, 1);
}

/**
 * Assign a letter grade based on the rounded average score.
 */
function assignGrade(float $average): string
{
    if ($average >= 90.0) {
        return 'A';
    } elseif ($average >= 80.0) {
        return 'B';
    } elseif ($average >= 70.0) {
        return 'C';
    } elseif ($average >= 60.0) {
        return 'D';
    } else {
        return 'F';
    }
}

/**
 * Find the highest and lowest scores using a loop.
 *
 * @param array<int, int|float> $scores
 * @return array{highest: float, lowest: float}
 */
function findMinMax(array $scores): array
{
    if (empty($scores)) {
        return ['highest' => 0.0, 'lowest' => 0.0];
    }

    $highest = (float) $scores[0];
    $lowest = (float) $scores[0];

    foreach ($scores as $score) {
        $value = (float) $score;
        if ($value > $highest) {
            $highest = $value;
        }
        if ($value < $lowest) {
            $lowest = $value;
        }
    }

    return ['highest' => $highest, 'lowest' => $lowest];
}

/**
 * Map a letter grade to its corresponding CSS class name.
 */
function getGradeClass(string $grade): string
{
    return match ($grade) {
        'A'     => 'grade-a',
        'B'     => 'grade-b',
        'C'     => 'grade-c',
        'D'     => 'grade-d',
        default => 'grade-f',
    };
}

// Compute statistics for each student
$results = [];
foreach ($students as $student) {
    $scores = $student['scores'];
    $average = calculateAverage($scores);
    $minMax = findMinMax($scores);
    $grade = assignGrade($average);

    $results[] = [
        'name'    => (string) $student['name'],
        'scores'  => $scores,
        'average' => $average,
        'highest' => $minMax['highest'],
        'lowest'  => $minMax['lowest'],
        'grade'   => $grade,
    ];
}

// Sort results by average descending, then by name ascending for ties
usort($results, static function (array $a, array $b): int {
    if ($a['average'] === $b['average']) {
        return strcmp($a['name'], $b['name']);
    }
    return ($b['average'] <=> $a['average']);
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grade Calculator - INS3064</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f6f9;
            color: #1f2937;
            margin: 32px auto;
            max-width: 960px;
            padding: 0 16px;
        }
        h1 {
            margin-bottom: 6px;
        }
        .subtitle {
            color: #4b5563;
            margin-top: 0;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        }
        th, td {
            border: 1px solid #d1d5db;
            padding: 10px 12px;
            text-align: center;
        }
        th {
            background-color: #111827;
            color: #ffffff;
            font-weight: 600;
        }
        td.name-col, td.scores-col {
            text-align: left;
        }
        tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .grade-a {
            background-color: #dcfce7;
            color: #166534;
            font-weight: 700;
        }
        .grade-b {
            background-color: #dbeafe;
            color: #1e40af;
            font-weight: 700;
        }
        .grade-c {
            background-color: #fef9c3;
            color: #854d0e;
            font-weight: 700;
        }
        .grade-d {
            background-color: #ffedd5;
            color: #9a3412;
            font-weight: 700;
        }
        .grade-f {
            background-color: #fee2e2;
            color: #991b1b;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <h1>Student Grade Calculator</h1>
    <p class="subtitle">Sorted by average score (descending)</p>

    <table>
        <thead>
            <tr>
                <th>Rank</th>
                <th>Name</th>
                <th>Scores</th>
                <th>Average</th>
                <th>Highest</th>
                <th>Lowest</th>
                <th>Grade</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($results as $index => $row): ?>
                <?php $gradeClass = getGradeClass($row['grade']); ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td class="name-col"><?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="scores-col"><?= htmlspecialchars(implode(', ', $row['scores']), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= number_format($row['average'], 1) ?></td>
                    <td><?= htmlspecialchars((string) $row['highest'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $row['lowest'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="<?= htmlspecialchars($gradeClass, ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($row['grade'], ENT_QUOTES, 'UTF-8') ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
