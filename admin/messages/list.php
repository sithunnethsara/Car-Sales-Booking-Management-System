<?php
require_once "../../config/db.php";
require_once "../../config/auth.php";
requireAdmin();

$title="Messages";
$cssPath="../../public/assets/style.css";
include "../../includes/header.php";

$res=$conn->query("
  SELECT m.*, u.name AS user_name, u.email AS user_email
  FROM messages m
  JOIN users u ON u.id=m.user_id
  ORDER BY m.id DESC
");
?>

<div class="container" style="margin-top:16px;">

  <!-- Title + Back Button -->
  <div style="display:flex;justify-content:space-between;align-items:center;">
    <h2>User Messages</h2>

    <a class="btn light" href="../dashboard.php">
      Back
    </a>
  </div>

  <div class="grid">
    <?php while($m=$res->fetch_assoc()){ ?>
      <div class="card">

        <div class="car-title">
          <?php echo htmlspecialchars($m['subject']); ?>
        </div>

        <div class="small">
          From: <?php echo htmlspecialchars($m['user_name']." (".$m['user_email'].")"); ?>
        </div>

        <div class="small">
          Status: <b><?php echo htmlspecialchars($m['status']); ?></b>
        </div>

        <div class="small" style="margin-top:8px;">
          <?php echo nl2br(htmlspecialchars($m['message'])); ?>
        </div>

        <div style="margin-top:12px;">
          <a class="btn light" href="reply.php?id=<?php echo (int)$m['id']; ?>">
            Reply / Close
          </a>
        </div>

      </div>
    <?php } ?>
  </div>

</div>

<?php include "../../includes/footer.php"; ?>