<?php
require_once(__DIR__ . "/../includes/auth.php");
require_once(__DIR__ . "/../config/db.php");
$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT i.*, CONCAT(t.first_name,' ',t.last_name) tenant, t.email, t.phone FROM invoices i JOIN tenants t ON t.tenant_id=i.tenant_id WHERE i.invoice_id=?");
$stmt->execute([$id]);
$inv = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$inv) { die("Invoice not found"); }
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Invoice #<?= $inv['invoice_id'] ?></title>
  <style>
    body {
      font-family: 'Arial', sans-serif;
      padding: 40px;
      max-width: 800px;
      margin: auto;
      color: #000;
    }

    .header {
      text-align: center;
      margin-bottom: 40px;
    }

    .header img {
      height: 80px;
      margin-bottom: 10px;
    }

    .header .contact-info {
      font-size: 14px;
      line-height: 1.6;
      font-weight: bold;
    }

    .section {
      margin-bottom: 30px;
    }

    .section h2 {
      font-size: 18px;
      margin-bottom: 10px;
    }

    .info-table, .desc-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    .info-table td, .desc-table td, .desc-table th {
      border: 1px solid #000;
      padding: 10px;
      font-size: 14px;
    }

    .desc-table th {
      background-color: #f2f2f2;
      text-align: left;
    }

    .desc-table td.amount {
      text-align: right;
    }

    .footer {
      margin-top: 40px;
      font-size: 14px;
    }
  </style>
</head>
<body onload="window.print()">
  <div class="header">
    <img src="/assets/images/3D Logo.png" alt="Sannera Logo">
    <div class="contact-info">
      sannerasanpablo@gmail.com<br>
      0998 998 6842<br>
      Brgy. San Antonio II, San Pablo City, Philippines
    </div>
  </div>

  <div class="section">
    <h2>Bill To:</h2>
    <p>
      <strong>Name:</strong> <?= htmlspecialchars($inv['tenant']) ?><br>
      <strong>Email:</strong> <?= htmlspecialchars($inv['email']) ?><br>
      <strong>Phone:</strong> <?= htmlspecialchars($inv['phone']) ?>
    </p>
  </div>

  <div class="section">
    <h2>Invoice Details</h2>
    <table class="info-table">
      <tr>
        <td><strong>Invoice Number</strong></td>
        <td>#<?= $inv['invoice_id'] ?></td>
      </tr>
      <tr>
        <td><strong>Invoice Date</strong></td>
        <td><?= date('F j, Y') ?></td>
      </tr>
      <tr>
        <td><strong>Due Date</strong></td>
        <td><?= date('F j, Y', strtotime($inv['due_date'])) ?></td>
      </tr>
      <tr>
        <td><strong>Status</strong></td>
        <td><?= ucfirst($inv['status']) ?></td>
      </tr>
    </table>
  </div>

  <div class="section">
    <h2>Charges</h2>
    <table class="desc-table">
      <tr>
        <th>Description</th>
        <th>Amount</th>
      </tr>
      <tr>
        <td>Monthly Rents</td>
        <td class="amount"><?= number_format($inv['amount'], 2) ?> pesos</td>
      </tr>
      <tr>
        <td>Downpayment</td>
        <td class="amount">0.00 pesos</td>
      </tr>
      <tr>
        <td><strong>Balances</strong></td>
        <td class="amount"><strong><?= number_format($inv['amount'], 2) ?> pesos</strong></td>
      </tr>
    </table>
  </div>

<div class="footer">
    <em>This is a system-generated invoice.</em>
  </div>

  <script>
    window.onload = function () {
      window.print();
    };

    window.onafterprint = function () {
      window.location.href = "invoices.php";
    };
  </script>
</body>
</html>
