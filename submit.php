<?php
require_once 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$amount = isset($_POST['amount']) ? (float)$_POST['amount'] : 0;
$category = trim($_POST['category'] ?? '');
$expense_date = $_POST['expense_date'] ?? '';
$note = trim($_POST['note'] ?? '');

if ($amount <= 0 || $category === '' || $expense_date === '') {
    header('Location: index.php');
    exit;
}

$stmt = $mysqli->prepare("INSERT INTO expenses (amount, category, expense_date, note) VALUES (?, ?, ?, ?)");
$stmt->bind_param('dsss', $amount, $category, $expense_date, $note);
$ok = $stmt->execute();
$stmt->close();

header('Location: index.php');
exit;
?>