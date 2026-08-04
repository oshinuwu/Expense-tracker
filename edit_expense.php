<?php
require_once 'config.php';
requireLogin();

$userId = currentUserId();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $amount = floatval($_POST['amount'] ?? 0);
    $category = trim($_POST['category'] ?? 'Other');
    $date = $_POST['date'] ?? date('Y-m-d');
    $note = trim($_POST['note'] ?? '');

    if ($id > 0 && $title !== '' && $amount > 0) {
        $stmt = $db->prepare('UPDATE expenses SET title = ?, amount = ?, category = ?, expense_date = ?, note = ? WHERE id = ? AND user_id = ?');
        $stmt->execute([$title, $amount, $category, $date, $note, $id, $userId]);
    }
}

header('Location: dashboard.php');
exit;
