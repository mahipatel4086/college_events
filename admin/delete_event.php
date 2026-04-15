<?php
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$eventId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$eventId) {
    header('Location: events.php');
    exit;
}

$stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
$stmt->execute([$eventId]);

header('Location: events.php?deleted=1');
exit;
