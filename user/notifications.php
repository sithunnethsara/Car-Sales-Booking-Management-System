<?php
require_once "../config/db.php";
require_once "../config/auth.php";
requireUser();

$title="Notifications";
$cssPath="../public/assets/style.css";
include "../includes/header.php";
include "../includes/navbar.php";

$userId=currentUserId();

// mark all read
$conn->query("UPDATE notifications SET is_read=1 WHERE user_id=".(int)$userId);

$stmt = $conn->prepare("SELECT * FROM notifications WHERE user_id=? ORDER BY id DESC");
$stmt->bind_param("i", $userId);
$stmt->execute();
$res = $stmt->get_result();
?>
<div class="container" style="margin-top:16px;">
  <h2>Notifications</h2>
  <div class="grid">
    <?php while($n = $res->fetch_assoc()){ ?>
      <div class="card">
        <div class="car-title"><?php echo htmlspecialchars($n['title']); ?></div>
        <div class="small"><?php echo htmlspecialchars($n['message']); ?></div>
        <div class="small" style="margin-top:8px;color:#777;"><?php echo htmlspecialchars($n['created_at']); ?></div>
      </div>
    <?php } ?>
  </div>
</div>
<?php
$stmt->close();
include "../includes/footer.php";
?>