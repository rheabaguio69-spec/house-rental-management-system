<?php
require_once(__DIR__ . "/../includes/auth.php");
require_once(__DIR__ . "/../config/db.php");

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $tenant_id = intval($_POST['tenant_id'] ?? 0);
  $amount = floatval($_POST['amount'] ?? 0);
  $due = $_POST['due_date'] ?? date('Y-m-d');
  if ($tenant_id && $amount > 0) {
    $stmt = $conn->prepare("INSERT INTO invoices (tenant_id, amount, due_date, status) VALUES (?,?,?, 'unpaid')");
    $stmt->execute([$tenant_id, $amount, $due]);
    header("Location: /public/invoices.php");
    exit;
  }
}
$tenants = $conn->query("SELECT tenant_id, CONCAT(first_name,' ',last_name) name FROM tenants ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
$invoices = $conn->query("SELECT i.*, CONCAT(t.first_name,' ',t.last_name) tenant FROM invoices i JOIN tenants t ON t.tenant_id=i.tenant_id ORDER BY i.invoice_id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="/assets/css/styles.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<title>Invoices</title>
</head>
<body>
<?php include("sidebar.php"); ?>
<div class="container">
  <div class="card-box">
    <h2>Invoices</h2>
    <form method="post" style="display:grid;grid-template-columns:1fr 1fr 1fr 140px;gap:10px">
      <select name="tenant_id" required>
        <option value="">Select tenant</option>
        <?php foreach($tenants as $t): ?>
          <option value="<?= $t['tenant_id'] ?>"><?= htmlspecialchars($t['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <input type="number" step="0.01" name="amount" placeholder="Amount" required>
      <input type="date" name="due_date" required>
      <button type="submit">Create</button>
    </form>
    <table class="table">
      <tr><th>ID</th><th>Tenant</th><th>Amount</th><th>Due</th><th>Status</th><th>Actions</th></tr>
      <?php foreach($invoices as $i): ?>
        <tr>
          <td><?= $i['invoice_id'] ?></td>
          <td><?= htmlspecialchars($i['tenant']) ?></td>
          <td><?= number_format($i['amount'],2) ?></td>
          <td><?= htmlspecialchars($i['due_date']) ?></td>
          <td><?= $i['status'] ?></td>
          <td>
          <a class="print-btn" href="/public/invoice_print.php?id=<?= $i['invoice_id'] ?>">
          <i class="fas fa-print icon"></i> Print 
          </a>
          </td>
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
