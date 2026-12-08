<?php
include 'header.php';

$sid = trim($_GET['student_id'] ?? '');
$rows = [];

if ($sid !== '') {
    $stmt = $pdo->prepare("SELECT r.*, e.title, e.event_date, e.event_time, e.venue
                           FROM registrations r JOIN events e ON e.id = r.event_id
                           WHERE r.student_id = ?
                           ORDER BY e.event_date, e.event_time");
    $stmt->execute([$sid]);
    $rows = $stmt->fetchAll();
}
?>
<h2>My Registrations</h2>

<?php if (isset($_GET['msg'])): ?>
    <p class="notice"><?= e($_GET['msg']) ?></p>
<?php endif; ?>

<form method="get" class="form">
    <label for="student_id">Enter your Student ID</label>
    <input type="text" id="student_id" name="student_id" value="<?= e($sid) ?>" required>
    <button type="submit" class="btn">Search</button>
</form>

<?php if ($sid !== ''): ?>
    <?php if (!$rows): ?>
        <p>No registrations found for this Student ID.</p>
    <?php else: ?>
        <div class="grid">
        <?php foreach ($rows as $r): ?>
            <div class="card">
                <h3><?= e($r['title']) ?></h3>
                <p class="meta">
                    <?= e(date('D, d M Y', strtotime($r['event_date']))) ?> at
                    <?= e(date('h:i A', strtotime($r['event_time']))) ?><br>
                    Venue: <?= e($r['venue']) ?>
                </p>

                <form method="post" action="update.php" class="form small">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <input type="hidden" name="student_id" value="<?= e($sid) ?>">
                    <label>Name</label>
                    <input type="text" name="student_name" value="<?= e($r['student_name']) ?>" required>
                    <label>Email</label>
                    <input type="email" name="email" value="<?= e($r['email']) ?>" required>
                    <button type="submit" class="btn">Update</button>
                </form>

                <form method="post" action="cancel.php" class="cancelForm">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <input type="hidden" name="student_id" value="<?= e($sid) ?>">
                    <button type="submit" class="btn danger">Cancel Registration</button>
                </form>
            </div>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php include 'footer.php'; ?>
