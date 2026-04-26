<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'config.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    header("Location: index.php?error=empty");
    exit();
}

$stmt = $conn->prepare("SELECT password_hash FROM admins WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    if (password_verify($password, $row['password_hash'])) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        // Optional: log wrong password attempt
        error_log("Admin login failed: wrong password for $username");
    }
}
header("Location: index.php?error=1");
exit();
?>