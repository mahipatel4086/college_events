<?php
$pageTitle = 'Admin Dashboard';
require_once 'admin_header.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$totalEvents        = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
$totalStudents      = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalRegistrations = $pdo->query("SELECT COUNT(*) FROM registrations")->fetchColumn();
$totalRevenue       = $pdo->query("SELECT COALESCE(SUM(amount), 0) FROM payments")->fetchColumn();

// Recent registrations
$stmt = $pdo->query("
    SELECT r.registered_at, s.name AS student_name, e.title AS event_title
    FROM registrations r
    JOIN students s ON r.student_id = s.id
    JOIN events e ON r.event_id = e.id
    ORDER BY r.registered_at DESC
    LIMIT 5
");
$recentRegistrations = $stmt->fetchAll();
?>

<h2 style="margin-bottom:1.5rem;">Dashboard</h2>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-number"><?= (int)$totalEvents ?></div>
        <div class="stat-label">Total Events</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?= (int)$totalStudents ?></div>
        <div class="stat-label">Registered Students</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?= (int)$totalRegistrations ?></div>
        <div class="stat-label">Event Registrations</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">$<?= number_format($totalRevenue, 2) ?></div>
        <div class="stat-label">Total Revenue</div>
    </div>
</div>

<h3 style="margin-bottom:1rem;">Recent Registrations</h3>
<?php if (empty($recentRegistrations)): ?>
    <div class="alert alert-info">No registrations yet.</div>
<?php else: ?>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Event</th>
                    <th>Registered At</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentRegistrations as $reg): ?>
                    <tr>
                        <td><?= htmlspecialchars($reg['student_name']) ?></td>
                        <td><?= htmlspecialchars($reg['event_title']) ?></td>
                        <td><?= htmlspecialchars(date('M d, Y g:i A', strtotime($reg['registered_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once 'admin_footer.php'; ?>
