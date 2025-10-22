<?php
require_once(__DIR__ . "/../includes/auth.php");
require_once(__DIR__ . "/../config/db.php");

$totalHouses = $conn->query("SELECT COUNT(*) AS c FROM houses")->fetch(PDO::FETCH_ASSOC)['c'] ?? 0;
$totalTenants = $conn->query("SELECT COUNT(*) AS c FROM tenants")->fetch(PDO::FETCH_ASSOC)['c'] ?? 0;
$monthPayments = $conn->query("SELECT IFNULL(SUM(amount_paid),0) AS s FROM payments WHERE MONTH(payment_date)=MONTH(CURDATE()) AND YEAR(payment_date)=YEAR(CURDATE())")->fetch(PDO::FETCH_ASSOC)['s'] ?? 0;
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard</title>
<link rel="stylesheet" href="/assets/css/styles.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php include("sidebar.php"); ?>
<div class="container">
  <h3>Welcome back administrator</h3>
  <div class="cards">
    <div class="card blue">
      <div>
        <div><?php echo $totalHouses; ?></div>
        <div>Total Houses</div>
      </div>
      <div class="icon"><i class="fas fa-home"></i></div>
    </div>
    <div class="card yellow">
      <div>
        <div><?php echo $totalTenants; ?></div>
        <div>Total Tenants</div>
      </div>
      <div class="icon"><i class="fas fa-users"></i></div>
    </div>
    <div class="card green">
      <div>
        <div><?php echo number_format((float)$monthPayments,2); ?></div>
        <div>Payments This Month</div>
      </div>
      <div class="icon"><i class="fas fa-file-invoice-dollar"></i></div>
    </div>

  </div>
</div>

<script>
  const sidebar = document.querySelector('.sidebar');
  const hamburger = document.querySelector('.hamburger');
  const container = document.querySelector('.container');
  const topbar = document.querySelector('.topbar');

  hamburger.addEventListener('click', () => {
    sidebar.classList.toggle('collapsed');
    topbar.classList.toggle('collapsed');
    container.classList.toggle('collapsed');
  });

  const userMenuBtn = document.getElementById('userMenuBtn');
  const userDropdown = document.getElementById('userDropdown');

  userMenuBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    userDropdown.classList.toggle('show');
  });

  document.addEventListener('click', () => {
    userDropdown.classList.remove('show');
  });
</script>

</body>
</html>
