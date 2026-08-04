<?php
require_once 'config.php';
requireLogin();

$userId = currentUserId();
$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $db->prepare('DELETE FROM expenses WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, $userId]);
}

header('Location: dashboard.php');
exit;
