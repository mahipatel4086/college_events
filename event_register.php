<?php
$pageTitle = 'Register for Event';
require_once 'includes/header.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit;
}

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

// Check if already registered
$stmt = $pdo->prepare("SELECT id FROM registrations WHERE student_id = ? AND event_id = ?");
$stmt->execute([$_SESSION['student_id'], $eventId]);
if ($stmt->fetch()) {
    header('Location: event_details.php?id=' . $eventId);
    exit;
}

if ($seatsLeft <= 0) {
    header('Location: event_details.php?id=' . $eventId);
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid form submission.';
    } else {
        // Re-check seats
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE event_id = ?");
        $stmt->execute([$eventId]);
        $currentCount = $stmt->fetchColumn();

        if ($currentCount >= $event['max_seats']) {
            $error = 'Sorry, this event is now fully booked.';
        } else {
            $pdo->beginTransaction();
            try {
                // Create registration
                $stmt = $pdo->prepare("INSERT INTO registrations (student_id, event_id) VALUES (?, ?)");
                $stmt->execute([$_SESSION['student_id'], $eventId]);
                $registrationId = $pdo->lastInsertId();

                if ($event['fee'] > 0) {
                    $pdo->commit();
                    // Redirect to payment page
                    header('Location: payment.php?registration_id=' . $registrationId);
                    exit;
                } else {
                    // Free event - create a zero-amount payment record
                    $transactionId = 'FREE-' . strtoupper(bin2hex(random_bytes(8)));
                    $stmt = $pdo->prepare("INSERT INTO payments (registration_id, amount, payment_method, transaction_id) VALUES (?, 0.00, 'none', ?)");
                    $stmt->execute([$registrationId, $transactionId]);
                    $pdo->commit();
                    header('Location: receipt.php?registration_id=' . $registrationId);
                    exit;
                }
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}

$csrfToken = generateCsrfToken();
?>

<div class="container">
    <div class="form-container" style="max-width:600px;">
        <h2>Confirm Registration</h2>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="card" style="box-shadow:none; padding:1rem; background:#f9fafb;">
            <h3><?= htmlspecialchars($event['title']) ?></h3>
            <div class="meta">
                <span>📅 <?= htmlspecialchars(date('M d, Y', strtotime($event['event_date']))) ?></span>
                <span>📍 <?= htmlspecialchars($event['location']) ?></span>
            </div>
            <p>
                <strong>Fee:</strong>
                <?= $event['fee'] > 0 ? '$' . number_format($event['fee'], 2) : 'Free' ?>
            </p>
        </div>

        <form method="POST" action="event_register.php?id=<?= (int)$event['id'] ?>" style="margin-top:1.5rem;">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

            <p style="margin-bottom:1rem;">
                You are about to register for <strong><?= htmlspecialchars($event['title']) ?></strong>.
                <?php if ($event['fee'] > 0): ?>
                    After confirming, you will be directed to the payment page.
                <?php endif; ?>
            </p>

            <button type="submit" class="btn btn-success" style="width:100%;">
                <?= $event['fee'] > 0 ? 'Continue to Payment' : 'Confirm Registration' ?>
            </button>
        </form>

        <br>
        <a href="event_details.php?id=<?= (int)$event['id'] ?>" class="btn btn-secondary btn-sm">← Back</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
