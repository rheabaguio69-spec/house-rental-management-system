<?php
require_once(__DIR__ . "/../config/db.php");
$uid = intval($_GET['uid'] ?? 0);
$hint = $_GET['hint'] ?? '';
$msg = $_GET['msg'] ?? '';
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="/assets/css/styles.css">
<title>Verify OTP</title>
</head>
<body>
<div class="container">
  <div class="card-box" style="max-width:500px">
    <h2>Verify OTP</h2>
    <?php if($msg): ?><div class="small"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
    <p class="small">Code hint: <b><?php echo htmlspecialchars($hint); ?></b></p>
    <form method="post" action="/public/verify_otp_action.php">
      <input type="hidden" name="uid" value="<?php echo $uid; ?>">
      <label>OTP Code</label>
      <input type="text" name="otp" maxlength="6" required>
      <label>New Password</label>
      <input type="password" name="newpass" required>
      <button type="submit">Reset Password</button>
    </form>
  </div>
</div>
</body>
</html>
