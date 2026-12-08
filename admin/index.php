<?php
require_once 'auth.php';
include 'header.php';

$events = $pdo->query("SELECT e.*, (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id) AS registered
                       FROM events e ORDER BY e.event_date DESC, e.event_time")->fetchAll();
?>
<h2>Manage Events</h2>

<?php if (isset($_GET['msg'])): ?>
    <p class="notice"><?= e($_GET['msg']) ?></p>
<?php endif; ?>

<p><a class="btn" href="event_form.php">+ Add New Event</a></p>

<div class="grid">
<?php foreach ($events as $ev): ?>
    <div class="card">
        <h3><?= e($ev['title']) ?></h3>
        <p class="meta">
            <?= e(date('D, d M Y', strtotime($ev['event_date']))) ?> at
            <?= e(date('h:i A', strtotime($ev['event_time']))) ?><br>
            Venue: <?= e($ev['venue']) ?><br>
            Registered: <?= (int)$ev['registered'] ?> / <?= (int)$ev['capacity'] ?>
        </p>
        <a class="btn" href="event_form.php?id=<?= (int)$ev['id'] ?>">Edit</a>
        <form method="post" action="delete.php" class="cancelForm" style="display:inline">
            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
            <input type="hidden" name="id" value="<?= (int)$ev['id'] ?>">
            <button type="submit" class="btn danger">Delete</button>
        </form>
    </div>
<?php endforeach; ?>
</div>
<?php if (!$events): ?><p>No events yet.</p><?php endif; ?>

<?php include 'footer.php'; ?>
