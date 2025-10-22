<?php
require_once(__DIR__ . "/../includes/auth.php");
require_once(__DIR__ . "/../config/db.php");

$month = date('Y-m');
$payments = $conn->query("
    SELECT p.payment_id, CONCAT(t.first_name,' ',t.last_name) AS tenant,
           p.amount_paid, p.payment_date
    FROM payments p
    JOIN invoices i ON i.invoice_id=p.invoice_id
    JOIN tenants t ON t.tenant_id=i.tenant_id
    WHERE DATE_FORMAT(p.payment_date,'%Y-%m')='$month'
    ORDER BY p.payment_date DESC
")->fetchAll(PDO::FETCH_ASSOC);

$outstanding = $conn->query("
    SELECT i.invoice_id, CONCAT(t.first_name,' ',t.last_name) AS tenant,
           i.amount, i.due_date
    FROM invoices i
    JOIN tenants t ON t.tenant_id=i.tenant_id
    WHERE i.status='unpaid'
    ORDER BY i.due_date ASC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="/assets/css/styles.css">
  <title>Reports</title>
</head>
<body>
<?php include("sidebar.php"); ?>
<div class="container">
  <div class="card-box">
    <h2>Payments (<?= $month ?>)</h2>
    <table class="table">
      <tr><th>ID</th><th>Tenant</th><th>Amount</th><th>Date</th></tr>
      <?php foreach($payments as $p): ?>
      <tr>
        <td><?= $p['payment_id'] ?></td>
        <td><?= htmlspecialchars($p['tenant']) ?></td>
        <td><?= number_format($p['amount_paid'],2) ?></td>
        <td><?= $p['payment_date'] ?></td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>

  <div class="card-box">
    <h2>Outstanding Invoices</h2>
    <table class="table">
      <tr><th>ID</th><th>Tenant</th><th>Amount</th><th>Due Date</th></tr>
      <?php foreach($outstanding as $o): ?>
      <tr>
        <td><?= $o['invoice_id'] ?></td>
        <td><?= htmlspecialchars($o['tenant']) ?></td>
        <td><?= number_format($o['amount'],2) ?></td>
        <td><?= $o['due_date'] ?></td>
      </tr>
      <?php endforeach; ?>
    </table>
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
