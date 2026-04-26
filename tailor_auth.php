<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'config.php';

$username = trim($_POST['username'] ?? '');
$pin = trim($_POST['pin'] ?? '');

if (empty($username) || empty($pin)) {
    header("Location: tailor_login.php?error=empty");
    exit();
}

// Check if username matches name OR phone (case-insensitive for name, exact for phone)
$stmt = $conn->prepare("SELECT id, name, pin_code FROM tailors WHERE name = ? OR phone = ?");
$stmt->bind_param("ss", $username, $username);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $stored_pin = trim((string)$row['pin_code']);
    if ($pin === $stored_pin) {
        $_SESSION['tailor_id'] = (int)$row['id'];
        session_regenerate_id(true);
        header("Location: tailor_dashboard.php");
        exit();
    }
}
// If not found or PIN mismatch
header("Location: tailor_login.php?error=1");
exit();
?>