<?php
$pageTitle = 'View Registrations';
require_once 'admin_header.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$eventFilter = filter_input(INPUT_GET, 'event_id', FILTER_VALIDATE_INT);

$events = $pdo->query("SELECT id, title FROM events ORDER BY event_date DESC")->fetchAll();

$query = "
    SELECT r.id AS registration_id, r.registered_at,
           s.name AS student_name, s.email AS student_email,
           e.title AS event_title, e.fee,
           p.transaction_id, p.amount, p.paid_at
    FROM registrations r
    JOIN students s ON r.student_id = s.id
    JOIN events e ON r.event_id = e.id
    LEFT JOIN payments p ON p.registration_id = r.id
";

$params = [];
if ($eventFilter) {
    $query .= " WHERE r.event_id = ?";
    $params[] = $eventFilter;
}
$query .= " ORDER BY r.registered_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$registrations = $stmt->fetchAll();
?>

<div class="page-header">
    <h2>Registrations</h2>
</div>

<div style="margin-bottom:1.5rem;">
    <form method="GET" action="registrations.php" style="display:flex; gap:1rem; align-items:center;">
        <label for="event_id"><strong>Filter by Event:</strong></label>
        <select name="event_id" id="event_id" style="padding:0.4rem; border-radius:6px; border:1px solid #d1d5db;">
            <option value="">All Events</option>
            <?php foreach ($events as $ev): ?>
                <option value="<?= (int)$ev['id'] ?>" <?= $eventFilter == $ev['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($ev['title']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary btn-sm">Filter</button>
    </form>
</div>

<?php if (empty($registrations)): ?>
    <div class="alert alert-info">No registrations found.</div>
<?php else: ?>
    <p style="margin-bottom:1rem; color:#6b7280;">Showing <?= count($registrations) ?> registration(s)</p>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Email</th>
                    <th>Event</th>
                    <th>Fee</th>
                    <th>Payment Status</th>
                    <th>Transaction ID</th>
                    <th>Registered At</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registrations as $reg): ?>
                    <tr>
                        <td><?= htmlspecialchars($reg['student_name']) ?></td>
                        <td><?= htmlspecialchars($reg['student_email']) ?></td>
                        <td><?= htmlspecialchars($reg['event_title']) ?></td>
                        <td><?= $reg['fee'] > 0 ? '$' . number_format($reg['fee'], 2) : 'Free' ?></td>
                        <td>
                            <?php if ($reg['transaction_id']): ?>
                                <span class="badge badge-success">Paid</span>
                            <?php else: ?>
                                <span class="badge badge-warning">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($reg['transaction_id'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars(date('M d, Y g:i A', strtotime($reg['registered_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once 'admin_footer.php'; ?>
