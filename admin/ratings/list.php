<?php
require_once "../../config/db.php";
require_once "../../config/auth.php";
requireAdmin();

$title="Ratings";
$cssPath="../../public/assets/style.css";
include "../../includes/header.php";

$res=$conn->query("
  SELECT r.*, u.name AS user_name
  FROM ratings r
  JOIN users u ON u.id=r.user_id
  ORDER BY r.id DESC
");
?>

<div class="container" style="margin-top:16px;">

  <!-- Title + Back Button -->
  <div style="display:flex;justify-content:space-between;align-items:center;">
    <h2>User Ratings</h2>

    <a class="btn light" href="../dashboard.php">
      Back
    </a>
  </div>

  <div class="grid">
    <?php while($r=$res->fetch_assoc()){ ?>
      <div class="card">

        <div class="car-title">
          <?php echo htmlspecialchars($r['user_name']); ?>
        </div>

        <div class="small">
          Stars: <b><?php echo (int)$r['stars']; ?>/5</b>
        </div>

        <div class="small">
          <?php echo htmlspecialchars($r['comment'] ?? ''); ?>
        </div>

        <div class="small" style="color:#777;margin-top:8px;">
          <?php echo htmlspecialchars($r['created_at']); ?>
        </div>

      </div>
    <?php } ?>
  </div>

</div>

<?php include "../../includes/footer.php"; ?>