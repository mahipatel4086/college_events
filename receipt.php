<?php
$pageTitle = 'Payment Receipt';
require_once 'includes/header.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit;
}

$registrationId = filter_input(INPUT_GET, 'registration_id', FILTER_VALIDATE_INT);
if (!$registrationId) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT r.id AS registration_id, r.registered_at,
           e.title, e.event_date, e.event_time, e.location, e.fee,
           s.name AS student_name, s.email AS student_email,
           p.amount, p.payment_method, p.transaction_id, p.paid_at
    FROM registrations r
    JOIN events e ON r.event_id = e.id
    JOIN students s ON r.student_id = s.id
    LEFT JOIN payments p ON p.registration_id = r.id
    WHERE r.id = ? AND r.student_id = ?
");
$stmt->execute([$registrationId, $_SESSION['student_id']]);
$receipt = $stmt->fetch();

if (!$receipt) {
    header('Location: index.php');
    exit;
}
?>

<div class="container">
    <div class="receipt">
        <h2>🧾 Registration Receipt</h2>

        <div class="alert alert-success" style="text-align:center;">
            Registration confirmed successfully!
        </div>

        <div class="receipt-row">
            <span class="label">Student Name</span>
            <span><?= htmlspecialchars($receipt['student_name']) ?></span>
        </div>

        <div class="receipt-row">
            <span class="label">Email</span>
            <span><?= htmlspecialchars($receipt['student_email']) ?></span>
        </div>

        <div class="receipt-row">
            <span class="label">Event</span>
            <span><?= htmlspecialchars($receipt['title']) ?></span>
        </div>

        <div class="receipt-row">
            <span class="label">Date &amp; Time</span>
            <span>
                <?= htmlspecialchars(date('M d, Y', strtotime($receipt['event_date']))) ?>
                at <?= htmlspecialchars(date('g:i A', strtotime($receipt['event_time']))) ?>
            </span>
        </div>

        <div class="receipt-row">
            <span class="label">Location</span>
            <span><?= htmlspecialchars($receipt['location']) ?></span>
        </div>

        <?php if ($receipt['transaction_id']): ?>
            <div class="receipt-row">
                <span class="label">Transaction ID</span>
                <span><?= htmlspecialchars($receipt['transaction_id']) ?></span>
            </div>

            <div class="receipt-row">
                <span class="label">Payment Method</span>
                <span><?= htmlspecialchars(ucfirst($receipt['payment_method'])) ?></span>
            </div>

            <div class="receipt-row">
                <span class="label">Paid At</span>
                <span><?= htmlspecialchars(date('M d, Y g:i A', strtotime($receipt['paid_at']))) ?></span>
            </div>
        <?php endif; ?>

        <div class="total">
            Total: $<?= number_format($receipt['amount'] ?? $receipt['fee'], 2) ?>
        </div>

        <div style="text-align:center; margin-top:1.5rem;" class="no-print">
            <button onclick="window.print()" class="btn btn-primary">🖨️ Print Receipt</button>
            <a href="my_events.php" class="btn btn-secondary">My Events</a>
            <a href="index.php" class="btn btn-secondary">Browse Events</a>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
