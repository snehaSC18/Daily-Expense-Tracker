<?php
// db.php - update these credentials for your environment
$DB_HOST = 'sql202.infinityfree.com';
$DB_USER = 'if0_40662509';
$DB_PASS = '1xJ5fRzZ';
$DB_NAME = 'if0_40662509_tracker';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    die("Database connection failed: " . $mysqli->connect_error);
}
$mysqli->set_charset("utf8mb4");
?>