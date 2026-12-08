<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id  = (int)($_POST['id'] ?? 0);
    $sid = trim($_POST['student_id'] ?? '');

    $stmt = $pdo->prepare("DELETE FROM registrations WHERE id = ? AND student_id = ?");
    $stmt->execute([$id, $sid]);

    header('Location: my_registrations.php?student_id=' . urlencode($sid) . '&msg=' . urlencode('Registration cancelled.'));
    exit;
}
header('Location: index.php');
