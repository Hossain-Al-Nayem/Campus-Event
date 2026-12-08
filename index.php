<?php
include 'header.php';

$sql = "SELECT e.*, (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id) AS registered
        FROM events e
        WHERE e.event_date >= CURDATE()
        ORDER BY e.event_date, e.event_time";
$events = $pdo->query($sql)->fetchAll();
?>
<h2>Upcoming Events</h2>

<?php if (isset($_GET['msg'])): ?>
    <p class="notice"><?= e($_GET['msg']) ?></p>
<?php endif; ?>

<?php if (!$events): ?>
    <p>No upcoming events.</p>
<?php endif; ?>

<div class="grid">
<?php foreach ($events as $ev):
    $left = $ev['capacity'] - $ev['registered']; ?>
    <div class="card">
        <h3><?= e($ev['title']) ?></h3>
        <p class="meta">
            <?= e(date('D, d M Y', strtotime($ev['event_date']))) ?> at
            <?= e(date('h:i A', strtotime($ev['event_time']))) ?><br>
            Venue: <?= e($ev['venue']) ?>
        </p>
        <p><?= e($ev['description']) ?></p>
        <p class="meta">Seats left: <?= max($left, 0) ?> / <?= (int)$ev['capacity'] ?></p>
        <?php if ($left > 0): ?>
            <a class="btn" href="register.php?event_id=<?= (int)$ev['id'] ?>">Register</a>
        <?php else: ?>
            <span class="full">Full</span>
        <?php endif; ?>
    </div>
<?php endforeach; ?>
</div>

<?php include 'footer.php'; ?>
