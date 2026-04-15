<?php
$pageTitle = 'Event Details';
require_once 'includes/header.php';

$eventId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$eventId) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT e.*, (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id) AS registered_count FROM events e WHERE e.id = ?");
$stmt->execute([$eventId]);
$event = $stmt->fetch();

if (!$event) {
    header('Location: index.php');
    exit;
}

$seatsLeft = $event['max_seats'] - $event['registered_count'];

$alreadyRegistered = false;
if (isset($_SESSION['student_id'])) {
    $stmt = $pdo->prepare("SELECT id FROM registrations WHERE student_id = ? AND event_id = ?");
    $stmt->execute([$_SESSION['student_id'], $eventId]);
    $alreadyRegistered = $stmt->fetch() !== false;
}
?>

<div class="container">
    <div class="card" style="max-width:700px; margin:2rem auto;">
        <h2 style="color:#1e3a5f; margin-bottom:1rem;"><?= htmlspecialchars($event['title']) ?></h2>

        <div class="meta" style="margin-bottom:1rem;">
            <span>📅 <?= htmlspecialchars(date('l, F d, Y', strtotime($event['event_date']))) ?></span><br>
            <span>⏰ <?= htmlspecialchars(date('g:i A', strtotime($event['event_time']))) ?></span><br>
            <span>📍 <?= htmlspecialchars($event['location']) ?></span><br>
            <span>🪑 <?= $seatsLeft ?> / <?= (int)$event['max_seats'] ?> seats available</span><br>
            <span>💰 <?= $event['fee'] > 0 ? '$' . number_format($event['fee'], 2) : 'Free' ?></span>
        </div>

        <p style="margin-bottom:1.5rem;"><?= nl2br(htmlspecialchars($event['description'])) ?></p>

        <?php if (!isset($_SESSION['student_id'])): ?>
            <div class="alert alert-info">Please <a href="login.php">login</a> or <a href="register.php">register</a> to sign up for this event.</div>
        <?php elseif ($alreadyRegistered): ?>
            <div class="alert alert-success">✅ You are already registered for this event.</div>
        <?php elseif ($seatsLeft <= 0): ?>
            <div class="alert alert-error">This event is fully booked.</div>
        <?php else: ?>
            <a href="event_register.php?id=<?= (int)$event['id'] ?>" class="btn btn-success">Register for this Event</a>
        <?php endif; ?>

        <br><br>
        <a href="index.php" class="btn btn-secondary btn-sm">← Back to Events</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
