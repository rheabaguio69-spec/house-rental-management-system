<?php
session_start();
if (isset($_SESSION['user_id'])) { header("Location:/public/dashboard.php"); exit; }
$msg = $_GET['msg'] ?? '';
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="/assets/css/styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Login & Forgot Pass — House Rental</title>
    
</head>
<body>
    <div class="auth-bg">
        <div class="auth-container">
        <div class="auth-left">
            <img src="/assets/images/3D Logo.png" alt="Sannera Logo" class="auth-logo">
        </div>

<div class="form-wrapper"> 
  <div class="slider slide-login">
    <div class="auth-card login-card">
      <h2 class="form-title">Login</h2>
      <?php if ($msg): ?>
        <div class="small"><?php echo htmlspecialchars($msg); ?></div>
      <?php endif; ?>
      <form method="post" action="/public/login_action.php" class="auth-form">
        <div class="form-group">
          <div class="input-icon-wrapper">
            <i class="fas fa-user input-icon"></i>
            <input type="text" id="username" name="username" placeholder=" " required />
            <label for="username">Username</label>
          </div>
        </div>

        <div class="form-group">
          <div class="input-icon-wrapper">
            <i class="fas fa-lock input-icon"></i>
            <input type="password" id="password" name="password" placeholder=" " required />
            <label for="password">Password</label>
          </div>
        </div>

        <button type="submit" class="auth-btn">Login</button>
      </form>
      <p class="small forgot-link">
        Forgot Password? <a href="#" id="to-otp">Reset via OTP</a>
      </p>
    </div>

    <div class="auth-card forgot-card">
      <h2 class="form-title">Forgot Password</h2>
      <form method="post" action="/public/send_otp.php" class="auth-form">
        <div class="form-group input-icon-wrapper">
          <input type="text" name="identifier" required placeholder=" ">
          <label>Email or Phone Number</label>
          <span class="icon-right">
            <i class="fa fa-envelope"></i>
          </span>
        </div>
        <button type="submit" class="auth-btn">Send OTP</button>
      </form>
      <p class="small forgot-link">
        <a href="#" id="back-to-login">Back to Login</a>
      </p>
    </div>
  </div>
</div>

  <script>
    const toOtp = document.getElementById("to-otp");
    const backToLogin = document.getElementById("back-to-login");
    const slider = document.querySelector(".slider");
    const container = document.querySelector(".auth-container"); 

    toOtp?.addEventListener("click", function (e) {
        e.preventDefault(); 
        slider.classList.remove("slide-login");
        slider.classList.add("slide-forgot");
        container.classList.remove("slide-login");
        container.classList.add("slide-forgot");
    });

    backToLogin?.addEventListener("click", function (e) {
        e.preventDefault();
        slider.classList.remove("slide-forgot");
        slider.classList.add("slide-login");
        container.classList.remove("slide-forgot");
        container.classList.add("slide-login");
    });
  </script>

</body>
</html>
