<?php
$pageTitle = 'My Registered Events';
require_once 'includes/header.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT r.id AS registration_id, r.registered_at,
           e.title, e.event_date, e.event_time, e.location, e.fee,
           p.transaction_id, p.amount
    FROM registrations r
    JOIN events e ON r.event_id = e.id
    LEFT JOIN payments p ON p.registration_id = r.id
    WHERE r.student_id = ?
    ORDER BY e.event_date ASC
");
$stmt->execute([$_SESSION['student_id']]);
$registrations = $stmt->fetchAll();
?>

<div class="container">
    <div class="page-header">
        <h2>My Registered Events</h2>
    </div>

    <?php if (empty($registrations)): ?>
        <div class="alert alert-info">
            You haven't registered for any events yet. <a href="index.php">Browse events</a> to get started!
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Date &amp; Time</th>
                        <th>Location</th>
                        <th>Fee</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registrations as $reg): ?>
                        <tr>
                            <td><?= htmlspecialchars($reg['title']) ?></td>
                            <td>
                                <?= htmlspecialchars(date('M d, Y', strtotime($reg['event_date']))) ?><br>
                                <small><?= htmlspecialchars(date('g:i A', strtotime($reg['event_time']))) ?></small>
                            </td>
                            <td><?= htmlspecialchars($reg['location']) ?></td>
                            <td>
                                <?= $reg['fee'] > 0 ? '$' . number_format($reg['fee'], 2) : 'Free' ?>
                            </td>
                            <td>
                                <?php if ($reg['transaction_id']): ?>
                                    <span class="badge badge-success">Paid</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($reg['transaction_id']): ?>
                                    <a href="receipt.php?registration_id=<?= (int)$reg['registration_id'] ?>" class="btn btn-primary btn-sm">View Receipt</a>
                                <?php else: ?>
                                    <a href="payment.php?registration_id=<?= (int)$reg['registration_id'] ?>" class="btn btn-success btn-sm">Pay Now</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
