<?php
require_once(__DIR__ . "/../config/db.php");

$identifier = trim($_POST['identifier'] ?? '');
if ($identifier === '') { header("Location: /public/forgot.php?msg=Enter+email+or+phone"); exit; }

// Find user by email or phone
$stmt = $conn->prepare("SELECT user_id, email, phone FROM users WHERE email=? OR phone=?");
$stmt->execute([$identifier, $identifier]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    header("Location: /public/forgot.php?msg=Account+not+found");
    exit;
}

$otp = random_int(100000, 999999);
$expires = (new DateTime("+10 minutes"))->format("Y-m-d H:i:s");

// Store OTP
$ins = $conn->prepare("INSERT INTO password_resets (user_id, otp_code, expires_at, used) VALUES (?,?,?,0)");
$ins->execute([$user['user_id'], $otp, $expires]);

// Send via email if available
if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
    @mail($identifier, "Your OTP Code", "Use this OTP to reset your password: $otp (expires in 10 minutes)");
}

$masked = substr((string)$otp, 0, 4) . "••";
header("Location: /public/verify_otp.php?uid={$user['user_id']}&hint=$masked");
