<?php
$pageTitle = 'College Events - Browse Events';
require_once 'includes/header.php';

$stmt = $pdo->query("SELECT e.*, (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id) AS registered_count FROM events e WHERE e.event_date >= CURDATE() ORDER BY e.event_date ASC");
$events = $stmt->fetchAll();
?>

<div class="container">
    <div class="hero">
        <h1>Upcoming College Events</h1>
        <p>Discover and register for exciting events happening on campus</p>
    </div>

    <?php if (empty($events)): ?>
        <div class="alert alert-info">No upcoming events at the moment. Check back later!</div>
    <?php else: ?>
        <div class="event-grid">
            <?php foreach ($events as $event): ?>
                <?php
                    $seatsLeft = $event['max_seats'] - $event['registered_count'];
                ?>
                <div class="card">
                    <h3><?= htmlspecialchars($event['title']) ?></h3>
                    <div class="meta">
                        <span>📅 <?= htmlspecialchars(date('M d, Y', strtotime($event['event_date']))) ?></span>
                        <span>⏰ <?= htmlspecialchars(date('g:i A', strtotime($event['event_time']))) ?></span>
                    </div>
                    <div class="meta">
                        <span>📍 <?= htmlspecialchars($event['location']) ?></span>
                        <span>
                            <?php if ($seatsLeft > 0): ?>
                                🪑 <?= $seatsLeft ?> seats left
                            <?php else: ?>
                                <span class="badge badge-full">Full</span>
                            <?php endif; ?>
                        </span>
                    </div>
                    <p style="margin-bottom:1rem;"><?= htmlspecialchars(substr($event['description'], 0, 120)) ?>...</p>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <?php if ($event['fee'] > 0): ?>
                            <span class="badge badge-paid">$<?= number_format($event['fee'], 2) ?></span>
                        <?php else: ?>
                            <span class="badge badge-free">Free</span>
                        <?php endif; ?>
                        <a href="event_details.php?id=<?= (int)$event['id'] ?>" class="btn btn-primary btn-sm">View Details</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
