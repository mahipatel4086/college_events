<?php require_once __DIR__ . '/../config/database.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Admin Panel') ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar">
    <a href="index.php" class="brand">🎓 Admin Panel</a>
    <div class="nav-links">
        <?php if (isset($_SESSION['admin_id'])): ?>
            <span style="color:#94a3b8;">Admin: <?= htmlspecialchars($_SESSION['admin_username']) ?></span>
            <a href="logout.php">Logout</a>
        <?php endif; ?>
    </div>
</nav>
<?php if (isset($_SESSION['admin_id'])): ?>
<div class="admin-layout">
    <div class="admin-sidebar">
        <a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>">📊 Dashboard</a>
        <a href="events.php" class="<?= in_array(basename($_SERVER['PHP_SELF']), ['events.php', 'add_event.php', 'edit_event.php']) ? 'active' : '' ?>">📅 Manage Events</a>
        <a href="registrations.php" class="<?= basename($_SERVER['PHP_SELF']) === 'registrations.php' ? 'active' : '' ?>">📋 Registrations</a>
        <a href="../index.php">🔙 View Site</a>
    </div>
    <div class="admin-content">
<?php endif; ?>
