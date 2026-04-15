<?php
$pageTitle = 'Edit Event';
require_once 'admin_header.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$eventId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$eventId) {
    header('Location: events.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
$stmt->execute([$eventId]);
$event = $stmt->fetch();

if (!$event) {
    header('Location: events.php');
    exit;
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid form submission.';
    } else {
        $title       = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $eventDate   = $_POST['event_date'] ?? '';
        $eventTime   = $_POST['event_time'] ?? '';
        $location    = trim($_POST['location'] ?? '');
        $maxSeats    = (int)($_POST['max_seats'] ?? 100);
        $fee         = (float)($_POST['fee'] ?? 0);

        if (empty($title) || empty($description) || empty($eventDate) || empty($eventTime) || empty($location)) {
            $error = 'Please fill in all required fields.';
        } elseif ($maxSeats < 1) {
            $error = 'Max seats must be at least 1.';
        } elseif ($fee < 0) {
            $error = 'Fee cannot be negative.';
        } else {
            $stmt = $pdo->prepare("UPDATE events SET title = ?, description = ?, event_date = ?, event_time = ?, location = ?, max_seats = ?, fee = ? WHERE id = ?");
            $stmt->execute([$title, $description, $eventDate, $eventTime, $location, $maxSeats, $fee, $eventId]);
            $success = 'Event updated successfully!';

            // Refresh event data
            $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
            $stmt->execute([$eventId]);
            $event = $stmt->fetch();
        }
    }
}

$csrfToken = generateCsrfToken();
?>

<h2 style="margin-bottom:1.5rem;">Edit Event</h2>

<?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<div class="card" style="max-width:700px;">
    <form method="POST" action="edit_event.php?id=<?= (int)$eventId ?>">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

        <div class="form-group">
            <label for="title">Event Title *</label>
            <input type="text" id="title" name="title" required value="<?= htmlspecialchars($event['title']) ?>">
        </div>

        <div class="form-group">
            <label for="description">Description *</label>
            <textarea id="description" name="description" rows="4" required><?= htmlspecialchars($event['description']) ?></textarea>
        </div>

        <div style="display:flex; gap:1rem;">
            <div class="form-group" style="flex:1;">
                <label for="event_date">Event Date *</label>
                <input type="date" id="event_date" name="event_date" required value="<?= htmlspecialchars($event['event_date']) ?>">
            </div>
            <div class="form-group" style="flex:1;">
                <label for="event_time">Event Time *</label>
                <input type="time" id="event_time" name="event_time" required value="<?= htmlspecialchars($event['event_time']) ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="location">Location *</label>
            <input type="text" id="location" name="location" required value="<?= htmlspecialchars($event['location']) ?>">
        </div>

        <div style="display:flex; gap:1rem;">
            <div class="form-group" style="flex:1;">
                <label for="max_seats">Max Seats</label>
                <input type="number" id="max_seats" name="max_seats" min="1" value="<?= (int)$event['max_seats'] ?>">
            </div>
            <div class="form-group" style="flex:1;">
                <label for="fee">Fee ($)</label>
                <input type="number" id="fee" name="fee" min="0" step="0.01" value="<?= number_format($event['fee'], 2, '.', '') ?>">
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Update Event</button>
        <a href="events.php" class="btn btn-secondary">Back to Events</a>
    </form>
</div>

<?php require_once 'admin_footer.php'; ?>
