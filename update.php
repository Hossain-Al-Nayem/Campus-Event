<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id    = (int)($_POST['id'] ?? 0);
    $sid   = trim($_POST['student_id'] ?? '');
    $name  = trim($_POST['student_name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $pdo->prepare("UPDATE registrations SET student_name = ?, email = ? WHERE id = ? AND student_id = ?");
        $stmt->execute([$name, $email, $id, $sid]);
        $msg = 'Registration updated.';
    } else {
        $msg = 'Invalid name or email.';
    }
    header('Location: my_registrations.php?student_id=' . urlencode($sid) . '&msg=' . urlencode($msg));
    exit;
}
header('Location: index.php');
