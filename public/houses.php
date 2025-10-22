<?php
require_once(__DIR__ . "/../includes/auth.php");
require_once(__DIR__ . "/../config/db.php");

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $type = trim($_POST['house_type'] ?? '');
  $status = $_POST['status'] ?? 'available';
  if ($type !== '') {
    $stmt = $conn->prepare("INSERT INTO houses (house_type, status) VALUES (?,?)");
    $stmt->execute([$type, $status]);
    header("Location: /public/houses.php");
    exit;
  }
}
$houses = $conn->query("SELECT * FROM houses ORDER BY house_id DESC")->fetchAll(PDO::FETCH_ASSOC);
$types = $conn->query("SELECT name FROM house_types ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="/assets/css/styles.css">
<title>Houses</title>
</head>
<body>
<?php include("sidebar.php"); ?>
<div class="container">
  <div class="card-box">
    <h2>Houses</h2>
    <form method="post" style="display:grid;grid-template-columns:1fr 1fr 140px; gap:10px">
      <input list="htypes" name="house_type" placeholder="House Type (e.g., Studio, 2BR)" required>
      <datalist id="htypes">
        <?php foreach($types as $t): ?><option value="<?= htmlspecialchars($t) ?>"><?php endforeach; ?>
      </datalist>
      <select name="status"><option>available</option><option>occupied</option></select>
      <button type="submit">Add</button>
    </form>
  <table class="table">
  <tr><th>ID</th><th>Type</th><th>Status</th><th>Action</th></tr>
  <?php foreach($houses as $r): ?>
    <tr>
        <button 
            onclick="openEditModal(<?= $t['id'] ?>, '<?= htmlspecialchars($t['name'], ENT_QUOTES) ?>')" 
            style="background-color:#007bff; color:white; padding:6px 12px; border-radius:4px; font-size:14px; cursor:pointer; width: 100px; border:none;">
            Edit
          </button>

          <form method="post" action="delete_houses.php" style="margin:0;" class="deleteForm">
            <input type="hidden" name="id" value="<?= $t['id'] ?>">
            <button 
              type="button" 
              class="deleteBtn" 
              data-id="<?= $t['id'] ?>" 
              style="background-color:#dc3545; color:white; padding:6px 12px; border:none; border-radius:4px; font-size:14px; cursor:pointer; width: 100px;">
              Delete
        </button>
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

