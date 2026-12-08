<?php
include 'header.php';

$event_id = (int)($_GET['event_id'] ?? $_POST['event_id'] ?? 0);
$stmt = $pdo->prepare("SELECT e.*, (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id) AS registered
                       FROM events e WHERE e.id = ?");
$stmt->execute([$event_id]);
$event = $stmt->fetch();

if (!$event) {
    echo '<p>Event not found.</p><a class="btn" href="index.php">Back</a>';
    include 'footer.php';
    exit;
}

$errors = [];
$name = $sid = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['student_name'] ?? '');
    $sid   = trim($_POST['student_id'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name === '') $errors[] = 'Name is required.';
    if ($sid === '') $errors[] = 'Student ID is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
    if ($event['registered'] >= $event['capacity']) $errors[] = 'Sorry, this event is full.';

    if (!$errors) {
        $check = $pdo->prepare("SELECT id FROM registrations WHERE event_id = ? AND student_id = ?");
        $check->execute([$event_id, $sid]);
        if ($check->fetch()) {
            $errors[] = 'This student ID is already registered for this event.';
        } else {
            $ins = $pdo->prepare("INSERT INTO registrations (event_id, student_name, student_id, email) VALUES (?, ?, ?, ?)");
            $ins->execute([$event_id, $name, $sid, $email]);
            header('Location: index.php?msg=' . urlencode('Registration successful!'));
            exit;
        }
    }
}
?>
<h2>Register: <?= e($event['title']) ?></h2>
<p class="meta"><?= e(date('D, d M Y', strtotime($event['event_date']))) ?> &middot; <?= e($event['venue']) ?></p>

<?php foreach ($errors as $err): ?>
    <p class="error"><?= e($err) ?></p>
<?php endforeach; ?>

<form method="post" class="form" id="regForm">
    <input type="hidden" name="event_id" value="<?= (int)$event_id ?>">

    <label for="student_name">Full Name</label>
    <input type="text" id="student_name" name="student_name" value="<?= e($name) ?>" required>

    <label for="student_id">Student ID</label>
    <input type="text" id="student_id" name="student_id" value="<?= e($sid) ?>" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= e($email) ?>" required>

    <button type="submit" class="btn">Submit Registration</button>
    <a href="index.php">Cancel</a>
</form>

<?php include 'footer.php'; ?>
