<?php
require_once 'auth.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$ev = ['title' => '', 'description' => '', 'venue' => '', 'event_date' => '', 'event_time' => '', 'capacity' => 50];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) { header('Location: index.php'); exit; }
    $ev = $found;
    $ev['event_time'] = substr($ev['event_time'], 0, 5);
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $ev = [
        'title'       => trim($_POST['title'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'venue'       => trim($_POST['venue'] ?? ''),
        'event_date'  => $_POST['event_date'] ?? '',
        'event_time'  => $_POST['event_time'] ?? '',
        'capacity'    => (int)($_POST['capacity'] ?? 0),
    ];
    if ($ev['title'] === '' || $ev['description'] === '' || $ev['venue'] === '') $errors[] = 'Title, description and venue are required.';
    if (!strtotime($ev['event_date']) || !strtotime($ev['event_time'])) $errors[] = 'Valid date and time are required.';
    if ($ev['capacity'] < 1) $errors[] = 'Capacity must be at least 1.';

    if (!$errors) {
        $vals = [$ev['title'], $ev['description'], $ev['venue'], $ev['event_date'], $ev['event_time'], $ev['capacity']];
        if ($id) {
            $stmt = $pdo->prepare("UPDATE events SET title=?, description=?, venue=?, event_date=?, event_time=?, capacity=? WHERE id=?");
            $stmt->execute(array_merge($vals, [$id]));
            $msg = 'Event updated.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO events (title, description, venue, event_date, event_time, capacity) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute($vals);
            $msg = 'Event added.';
        }
        header('Location: index.php?msg=' . urlencode($msg));
        exit;
    }
}
include 'header.php';
?>
<h2><?= $id ? 'Edit Event' : 'Add New Event' ?></h2>

<?php foreach ($errors as $err): ?><p class="error"><?= e($err) ?></p><?php endforeach; ?>

<form method="post" class="form">
    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
    <input type="hidden" name="id" value="<?= (int)$id ?>">

    <label for="title">Title</label>
    <input type="text" id="title" name="title" value="<?= e($ev['title']) ?>" required>

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4" required><?= e($ev['description']) ?></textarea>

    <label for="venue">Venue</label>
    <input type="text" id="venue" name="venue" value="<?= e($ev['venue']) ?>" required>

    <label for="event_date">Date</label>
    <input type="date" id="event_date" name="event_date" value="<?= e($ev['event_date']) ?>" required>

    <label for="event_time">Time</label>
    <input type="time" id="event_time" name="event_time" value="<?= e($ev['event_time']) ?>" required>

    <label for="capacity">Capacity</label>
    <input type="number" id="capacity" name="capacity" min="1" value="<?= (int)$ev['capacity'] ?>" required>

    <button type="submit" class="btn"><?= $id ? 'Save Changes' : 'Add Event' ?></button>
    <a href="index.php">Cancel</a>
</form>
<?php include 'footer.php'; ?>
