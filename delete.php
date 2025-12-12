<?php
require_once 'db.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: index.php');
    exit;
}
$stmt = $mysqli->prepare("DELETE FROM expenses WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->close();
header('Location: index.php');
exit;
?>