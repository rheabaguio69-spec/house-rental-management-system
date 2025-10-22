  <?php
  require_once(__DIR__ . "/../includes/auth.php");
  require_once(__DIR__ . "/../config/db.php");

  if ($_SERVER['REQUEST_METHOD']==='POST') {
    $first = trim($_POST['first_name'] ?? '');
    $last = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $house_id = intval($_POST['house_id'] ?? 0);
    if ($first && $last) {
      $stmt = $conn->prepare("INSERT INTO tenants (first_name,last_name,email,phone,house_id,registration_date) VALUES (?,?,?,?,?,CURDATE())");
      $stmt->execute([$first,$last,$email,$phone,$house_id ?: null]);
header("Location: /public/tenants.php");
      exit;
    }
  }
  $houses = $conn->query("SELECT * FROM houses WHERE status='available' ORDER BY house_type")->fetchAll(PDO::FETCH_ASSOC);
  $tenants = $conn->query("SELECT t.*, h.house_type FROM tenants t LEFT JOIN houses h ON h.house_id=t.house_id ORDER BY tenant_id DESC")->fetchAll(PDO::FETCH_ASSOC);
  ?>
  <!doctype html>
  <html>
  <head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="/assets/css/styles.css">
  <title>Tenants</title>
  </head>
  <body>
  <?php include("sidebar.php"); ?>
  <div class="container">
    <div class="card-box">
      <h2>Tenants</h2>
      <form method="post" style="display:grid;grid-template-columns:repeat(2,1fr);gap:10px">
        <input name="first_name" placeholder="First name" required>
        <input name="last_name" placeholder="Last name" required>
        <input type="email" name="email" placeholder="Email" required
      oninvalid="this.setCustomValidity('Please enter your email address')"
      oninput="this.setCustomValidity('')">
        <input name="phone" id="phone" placeholder="Phone"
      inputmode="numeric"
      pattern="[0-9]*"
      oninput="this.value=this.value.replace(/[^0-9]/g,'')"
      required>
        <select name="house_id">
          <option value="">Assign House (optional)</option>
          <?php foreach($houses as $h): ?>
            <option value="<?= $h['house_id'] ?>"><?= htmlspecialchars($h['house_type']) ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit">Add Tenant</button>
      </form>
      <table class="table">
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>House</th>
    <th>Reg Date</th>
    <th>Actions</th>
  </tr>
  <?php foreach($tenants as $t): ?>
    <tr>
      <td><?= $t['tenant_id'] ?></td>
      <td><?= htmlspecialchars($t['first_name'].' '.$t['last_name']) ?></td>
      <td><?= htmlspecialchars($t['email']) ?></td>
      <td><?= htmlspecialchars($t['phone']) ?></td>
      <td><?= htmlspecialchars($t['house_type'] ?? '') ?></td>
      <td><?= htmlspecialchars($t['registration_date']) ?></td>
      <td>
        <a href="edit_tenant.php?id=<?= $t['tenant_id'] ?>" class="btn btn-edit">Edit</a>
        <a href="delete_tenant.php?id=<?= $t['tenant_id'] ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this tenant?')">Delete</a>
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
    

