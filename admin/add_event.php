<?php
$pageTitle = 'Add Event';
require_once 'admin_header.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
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
            $stmt = $pdo->prepare("INSERT INTO events (title, description, event_date, event_time, location, max_seats, fee) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $description, $eventDate, $eventTime, $location, $maxSeats, $fee]);
            $success = 'Event created successfully!';
            // Clear form
            $_POST = [];
        }
    }
}

$csrfToken = generateCsrfToken();
?>

<h2 style="margin-bottom:1.5rem;">Add New Event</h2>

<?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?> <a href="events.php">View all events</a></div>
<?php endif; ?>

<div class="card" style="max-width:700px;">
    <form method="POST" action="add_event.php">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

        <div class="form-group">
            <label for="title">Event Title *</label>
            <input type="text" id="title" name="title" required value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="description">Description *</label>
            <textarea id="description" name="description" rows="4" required><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
        </div>

        <div style="display:flex; gap:1rem;">
            <div class="form-group" style="flex:1;">
                <label for="event_date">Event Date *</label>
                <input type="date" id="event_date" name="event_date" required value="<?= htmlspecialchars($_POST['event_date'] ?? '') ?>">
            </div>
            <div class="form-group" style="flex:1;">
                <label for="event_time">Event Time *</label>
                <input type="time" id="event_time" name="event_time" required value="<?= htmlspecialchars($_POST['event_time'] ?? '') ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="location">Location *</label>
            <input type="text" id="location" name="location" required value="<?= htmlspecialchars($_POST['location'] ?? '') ?>">
        </div>

        <div style="display:flex; gap:1rem;">
            <div class="form-group" style="flex:1;">
                <label for="max_seats">Max Seats</label>
                <input type="number" id="max_seats" name="max_seats" min="1" value="<?= htmlspecialchars($_POST['max_seats'] ?? '100') ?>">
            </div>
            <div class="form-group" style="flex:1;">
                <label for="fee">Fee ($)</label>
                <input type="number" id="fee" name="fee" min="0" step="0.01" value="<?= htmlspecialchars($_POST['fee'] ?? '0.00') ?>">
            </div>
        </div>

        <button type="submit" class="btn btn-success">Create Event</button>
        <a href="events.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php require_once 'admin_footer.php'; ?>
