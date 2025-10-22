<?php
require_once(__DIR__ . "/../config/db.php");
session_start();

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$stmt = $conn->prepare("SELECT user_id, username, password, role FROM users WHERE username=?");
$stmt->execute([$username]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if ($row && password_verify($password, $row['password'])) {
    $_SESSION['user_id'] = $row['user_id'];
    $_SESSION['username'] = $row['username'];
    $_SESSION['role'] = $row['role'];
    header("Location: /public/dashboard.php");
    exit;
}
header("Location: login_forgot.php?msg=" . urlencode("Invalid credentials"));
