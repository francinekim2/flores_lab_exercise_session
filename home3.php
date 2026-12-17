<?php
session_start();
$users = require 'users.php';

$username = 'Francine Flores';
$role = $_SESSION['role'] ?? '';
if (($_SESSION['username'] ?? '') !== $username || $role !== 'Student' || !isset($users[$username])) {
    header('Location: index.php');
    exit;
}

$student = $users[$username];
$totalUnits = array_sum(array_column($student['subjects'], 2));
$subjectCount = count($student['subjects']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vien's Home | Student Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="portal-body">
    <header class="portal-header">
        <div class="brand">
            <span class="brand-mark">SP</span>
            <div>
                <strong>Student Portal</strong>
                <span>Student dashboard</span>
            </div>
        </div>
        <a class="logout-link" href="logout.php">Log out</a>
    </header>

    <main class="page portal-page">
        <div class="page-heading">
            <div>
                <p class="eyebrow">Student dashboard</p>
                <h1>Hi, Francine Flores</h1>
            </div>
            <span class="status-pill">Student account</span>
        </div>

        <section class="stats" aria-label="Subject summary">
            <article class="stat-card">
                <span class="stat-label">Subjects</span>
                <strong><?= $subjectCount ?></strong>
            </article>
            <article class="stat-card">
                <span class="stat-label">Total units</span>
                <strong><?= $totalUnits ?></strong>
            </article>
        </section>

        <section class="box subject-panel">
            <div class="panel-heading">
                <div>
                    <p class="eyebrow">Current enrollment</p>
                    <h2>Your subjects</h2>
                </div>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Code</th><th>Subject</th><th>Units</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($student['subjects'] as [$code, $title, $units]): ?>
                            <tr>
                                <td><span class="course-code"><?= htmlspecialchars($code) ?></span></td>
                                <td><?= htmlspecialchars($title) ?></td>
                                <td><?= (int) $units ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="total">
                            <td colspan="2">Total units</td>
                            <td><?= $totalUnits ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
