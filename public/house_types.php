<?php
require_once(__DIR__ . "/../includes/auth.php");
require_once(__DIR__ . "/../config/db.php");

$conn->exec("CREATE TABLE IF NOT EXISTS house_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) UNIQUE
)");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = trim($_POST['house_type'] ?? '');
    if ($type !== '') {
        $stmt = $conn->prepare("INSERT INTO house_types (name) VALUES (?)");
        $stmt->execute([$type]);
        header("Location: /public/house_types.php");
        exit;
    }
}
$types = $conn->query("SELECT * FROM house_types ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="/assets/css/styles.css">
  <title>House Types</title>
</head>
<body>
<?php include("sidebar.php"); ?>
<div class="container">
  <div class="card-box">
    <h2>House Types</h2>
    <form method="post" style="display:flex;gap:10px;max-width:520px">
      <input name="house_type" placeholder=" " required>
      <button type="submit">Add</button>
    </form>
    <table class="table" style="margin-top:12px">
      <tr><th>ID</th><th>Name</th><th>Action</th></tr>
      <?php foreach($types as $t): ?>
        <tr>
          <td><?= $t['id'] ?></td>
          <td><?= htmlspecialchars($t['name']) ?></td>
          <td style="display: flex; gap: 3px;">
          <button 
            onclick="openEditModal(<?= $t['id'] ?>, '<?= htmlspecialchars($t['name'], ENT_QUOTES) ?>')" 
            style="background-color:#007bff; color:white; padding:6px 12px; border-radius:4px; font-size:14px; cursor:pointer; width: 100px; border:none;">
            Edit
          </button>

          <form method="post" action="delete_house_type.php" style="margin:0;" class="deleteForm">
            <input type="hidden" name="id" value="<?= $t['id'] ?>">
            <button 
              type="button" 
              class="deleteBtn" 
              data-id="<?= $t['id'] ?>" 
              style="background-color:#dc3545; color:white; padding:6px 12px; border:none; border-radius:4px; font-size:14px; cursor:pointer; width: 100px;">
              Delete
            </button>
          </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>  
  </div>
</div>

<div id="editModal" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background: rgba(0,0,0,0.5); align-items:center; justify-content:center;">
  <div style="background:#fff; padding:20px; border-radius:8px; max-width:400px; width:100%;">
    <h3>Edit House Type</h3>
    <form id="editForm" method="post" action="edit_house_type.php">
      <input type="hidden" name="id" id="editId">
      <input type="text" name="house_type" id="editName" required style="width: 100%; padding: 8px; margin-bottom: 12px; font-size: 16px;">
      <div style="text-align:right;">
        <button type="submit" style="background-color:#007bff; color:white; border:none; padding:8px 16px; border-radius:4px; cursor:pointer;">Save</button>
        <button type="button" onclick="closeEditModal()" style="margin-right:8px;">Cancel</button>
      </div>
    </form>
  </div>
</div>

<div id="deleteModal" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background: rgba(0,0,0,0.5); align-items:center; justify-content:center;">
  <div style="background:#fff; padding:20px; border-radius:8px; max-width:400px; width:100%;">
    <h3>Confirm Delete</h3>
    <p>Are you sure you want to delete this house type?</p>
    <form id="confirmDeleteForm" method="post" action="delete_house_type.php">
      <input type="hidden" name="id" id="deleteId">
      <div style="text-align:right;">
        <button type="submit" style="background-color:#dc3545; color:white; border:none; padding:8px 16px; border-radius:4px; cursor:pointer;">Delete</button>
        <button type="button" onclick="closeDeleteModal()" style="margin-right:8px;">Cancel</button>
      </div>
    </form>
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

  function openEditModal(id, name) {
    document.getElementById('editId').value = id;
    document.getElementById('editName').value = name;
    document.getElementById('editModal').style.display = 'flex';
  }

  function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
  }

  function openDeleteModal(id) {
    document.getElementById('deleteId').value = id;
    document.getElementById('deleteModal').style.display = 'flex';
  }

  function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
  }

  document.addEventListener('DOMContentLoaded', function () {
    const deleteButtons = document.querySelectorAll('.deleteBtn');
    deleteButtons.forEach(button => {
      button.addEventListener('click', function () {
        const id = this.dataset.id;
        openDeleteModal(id);
      });
    });
  });

</script>

</body>
</html>
