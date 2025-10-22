<?php
require_once(__DIR__ . "/../includes/auth.php");
require_once(__DIR__ . "/../config/db.php");

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $invoice_id = intval($_POST['invoice_id'] ?? 0);
  $amount = floatval($_POST['amount_paid'] ?? 0);
  if ($invoice_id && $amount > 0) {
    $stmt = $conn->prepare("INSERT INTO payments (invoice_id, amount_paid, payment_date) VALUES (?,?, CURDATE())");
    $stmt->execute([$invoice_id, $amount]);
    // mark invoice paid if covered
    $sum = $conn->query("SELECT SUM(amount_paid) s FROM payments WHERE invoice_id=".$invoice_id)->fetch(PDO::FETCH_ASSOC)['s'] ?? 0;
    $due = $conn->query("SELECT amount FROM invoices WHERE invoice_id=".$invoice_id)->fetch(PDO::FETCH_ASSOC)['amount'] ?? 0;
    if ($sum >= $due) { $conn->query("UPDATE invoices SET status='paid' WHERE invoice_id=".$invoice_id); }
    header("Location: /public/payments.php");
    exit;
  }
}

$invoices = $conn->query("SELECT i.invoice_id, CONCAT(t.first_name,' ',t.last_name) tenant, i.amount, i.status FROM invoices i JOIN tenants t ON t.tenant_id=i.tenant_id ORDER BY i.invoice_id DESC")->fetchAll(PDO::FETCH_ASSOC);
$payments = $conn->query("SELECT p.*, i.invoice_id, CONCAT(t.first_name,' ',t.last_name) tenant FROM payments p JOIN invoices i ON i.invoice_id=p.invoice_id JOIN tenants t ON t.tenant_id=i.tenant_id ORDER BY p.payment_id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="/assets/css/styles.css">
<title>Payments</title>
</head>
<body>
<?php include("sidebar.php"); ?>
<div class="container">
  <div class="card-box">
    <h2>Record Payment</h2>
    <form method="post" style="display:grid;grid-template-columns:1fr 1fr 140px;gap:10px">
      <select name="invoice_id" required>
        <option value="">Invoice (Tenant — Amount — Status)</option>
        <?php foreach($invoices as $i): ?>
          <option value="<?= $i['invoice_id'] ?>">
            #<?= $i['invoice_id'] ?> — <?= htmlspecialchars($i['tenant']) ?> — <?= number_format($i['amount'],2) ?> — <?= $i['status'] ?>
          </option>
        <?php endforeach; ?>
      </select>
      <input type="number" step="0.01" name="amount_paid" placeholder="Amount Paid" required>
      <button type="submit">Save</button>
    </form>
    <h3>Payment History</h3>
    <table class="table">
      <tr><th>ID</th><th>Invoice</th><th>Tenant</th><th>Amount Paid</th><th>Date</th></tr>
      <?php foreach($payments as $p): ?>
        <tr>
          <td><?= $p['payment_id'] ?></td>
          <td>#<?= $p['invoice_id'] ?></td>
          <td><?= htmlspecialchars($p['tenant']) ?></td>
          <td><?= number_format($p['amount_paid'],2) ?></td>
          <td><?= htmlspecialchars($p['payment_date']) ?></td>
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
