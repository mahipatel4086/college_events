<?php require_once __DIR__ . '/../config/database.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'College Events') ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars($basePath ?? '') ?>assets/css/style.css">
</head>
<body>
<nav class="navbar">
    <a href="<?= htmlspecialchars($basePath ?? '') ?>index.php" class="brand">🎓 College Events</a>
    <div class="nav-links">
        <a href="<?= htmlspecialchars($basePath ?? '') ?>index.php">Events</a>
        <?php if (isset($_SESSION['student_id'])): ?>
            <a href="<?= htmlspecialchars($basePath ?? '') ?>my_events.php">My Events</a>
            <span style="color:#94a3b8;">Hi, <?= htmlspecialchars($_SESSION['student_name']) ?></span>
            <a href="<?= htmlspecialchars($basePath ?? '') ?>logout.php">Logout</a>
        <?php else: ?>
            <a href="<?= htmlspecialchars($basePath ?? '') ?>login.php">Login</a>
            <a href="<?= htmlspecialchars($basePath ?? '') ?>register.php">Register</a>
        <?php endif; ?>
    </div>
</nav>
