<?php
session_start();
$users = require 'users.php';

$username = $_SESSION['username'] ?? '';
$role = $_SESSION['role'] ?? '';
if ($username !== 'admin' || $role !== 'Admin' || !isset($users[$username])) {
    header('Location: index.php');
    exit;
}

$students = array_filter($users, fn($user) => $user['role'] === 'Student');
$studentCount = count($students);
$subjectCount = array_sum(array_map(
    fn($student) => count($student['subjects']),
    $students
));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Home | Student Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="admin-body">
    <header class="admin-header">
        <div class="brand">
            <span class="brand-mark">SP</span>
            <div>
                <strong>Student Portal</strong>
                <span>Administrator</span>
            </div>
        </div>
        <a class="logout-link" href="logout.php">Log out</a>
    </header>

    <main class="page admin-page">
        <div class="page-heading">
            <div>
                <p class="eyebrow">Admin dashboard</p>
                <h1>Hi, Admin</h1>
            </div>
            <span class="status-pill">Active</span>
        </div>

        <section class="stats" aria-label="Portal summary">
            <article class="stat-card">
                <span class="stat-label">Students</span>
                <strong><?= $studentCount ?></strong>
            </article>
            <article class="stat-card">
                <span class="stat-label">Subjects</span>
                <strong><?= $subjectCount ?></strong>
            </article>
        </section>

        <div class="student-grid">
            <?php foreach ($students as $name => $student): ?>
                <section class="box student-card">
                    <div class="student-card-header">
                        <div class="avatar"><?= htmlspecialchars(strtoupper(substr($name, 0, 1))) ?></div>
                        <div>
                            <p class="student-name"><?= htmlspecialchars(ucfirst($name)) ?></p>
                            <p class="student-meta">Student record</p>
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
                                    <td><?= array_sum(array_column($student['subjects'], 2)) ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>
