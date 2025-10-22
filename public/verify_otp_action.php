<?php
require_once(__DIR__ . "/../config/db.php");

$uid = intval($_POST['uid'] ?? 0);
$otp = trim($_POST['otp'] ?? '');
$newpass = $_POST['newpass'] ?? '';

if (!$uid || !$otp || !$newpass) { header("Location: /public/forgot.php?msg=Missing+fields"); exit; }

// latest unused otp
$stmt = $conn->prepare("SELECT reset_id, otp_code, expires_at, used FROM password_resets WHERE user_id=? AND used=0 ORDER BY reset_id DESC LIMIT 1");
$stmt->execute([$uid]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row) { header("Location: /public/forgot.php?msg=No+OTP+requested"); exit; }

if (new DateTime() > new DateTime($row['expires_at'])) {
    header("Location: /public/forgot.php?msg=OTP+expired"); exit;
}
if ($otp !== $row['otp_code']) {
    header("Location: /public/verify_otp.php?uid=$uid&msg=Invalid+OTP"); exit;
}

// Update password
$hash = password_hash($newpass, PASSWORD_BCRYPT);
$upd = $conn->prepare("UPDATE users SET password=? WHERE user_id=?");
$upd->execute([$hash, $uid]);

// mark used
$u2 = $conn->prepare("UPDATE password_resets SET used=1 WHERE reset_id=?");
$u2->execute([$row['reset_id']]);

header("Location: /index.php?msg=Password+updated.+Please+login.");
