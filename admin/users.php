<?php
require_once "../config/db.php";
require_once "../config/auth.php";
requireAdmin();

$title="Users";
$cssPath="../public/assets/style.css";
include "../includes/header.php";

$res = $conn->query("SELECT id,name,email,phone,created_at FROM users ORDER BY id DESC");
?>

<div class="container" style="margin-top:16px;">

  <!-- Header with Back Button -->
  <div style="display:flex; justify-content:space-between; align-items:center;">
    <h2>Registered Users</h2>

    <a class="btn" href="dashboard.php">
      Back
    </a>
  </div>

  <div class="grid">
    <?php while($u = $res->fetch_assoc()){ ?>
      <div class="card">

        <div class="car-title">
          <?php echo htmlspecialchars($u['name']); ?>
        </div>

        <div class="small">
          <?php echo htmlspecialchars($u['email']); ?>
        </div>

        <div class="small">
          <?php echo htmlspecialchars($u['phone'] ?? ''); ?>
        </div>

        <div class="small" style="color:#777;margin-top:8px;">
          <?php echo htmlspecialchars($u['created_at']); ?>
        </div>

        <!-- DELETE BUTTON -->
        <div style="margin-top:12px;">
          <a class="btn danger"
             onclick="return confirm('Delete this user?')"
             href="user-delete.php?id=<?php echo (int)$u['id']; ?>">
             Delete
          </a>
        </div>

      </div>
    <?php } ?>
  </div>

</div>

<?php include "../includes/footer.php"; ?>