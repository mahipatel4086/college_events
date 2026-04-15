<?php
$pageTitle = 'Manage Events';
require_once 'admin_header.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->query("
    SELECT e.*,
           (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id) AS registered_count
    FROM events e
    ORDER BY e.event_date DESC
");
$events = $stmt->fetchAll();
?>

<div class="page-header">
    <h2>Manage Events</h2>
    <a href="add_event.php" class="btn btn-success">+ Add New Event</a>
</div>

<?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">Event deleted successfully.</div>
<?php endif; ?>

<?php if (empty($events)): ?>
    <div class="alert alert-info">No events found. Create your first event!</div>
<?php else: ?>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Location</th>
                    <th>Fee</th>
                    <th>Seats</th>
                    <th>Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($events as $event): ?>
                    <tr>
                        <td><?= htmlspecialchars($event['title']) ?></td>
                        <td><?= htmlspecialchars(date('M d, Y', strtotime($event['event_date']))) ?></td>
                        <td><?= htmlspecialchars($event['location']) ?></td>
                        <td><?= $event['fee'] > 0 ? '$' . number_format($event['fee'], 2) : 'Free' ?></td>
                        <td><?= (int)$event['max_seats'] ?></td>
                        <td><?= (int)$event['registered_count'] ?></td>
                        <td>
                            <a href="edit_event.php?id=<?= (int)$event['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                            <a href="delete_event.php?id=<?= (int)$event['id'] ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Are you sure you want to delete this event?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once 'admin_footer.php'; ?>
