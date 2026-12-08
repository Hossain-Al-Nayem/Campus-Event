<?php
require_once 'auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
    $stmt->execute([(int)($_POST['id'] ?? 0)]);
    header('Location: index.php?msg=' . urlencode('Event deleted.'));
    exit;
}
header('Location: index.php');
