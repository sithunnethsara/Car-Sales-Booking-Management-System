<?php
require_once "../config/auth.php";
requireAdmin();

require_once "../config/db.php";
require_once "../config/constants.php";

$title = "Admin Dashboard | " . SITE_NAME;
$cssPath = "../public/assets/style.css";

include "../includes/header.php";
include "../includes/navbar.php";
?>

<div class="container admin-page" style="margin-top:16px;">
  <div class="card admin-card">
    <h2>Admin Dashboard</h2>

    <div class="small">
      Welcome, <b><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?></b>
    </div>

    <div class="admin-links" style="margin-top:12px;">
      <a class="btn light" href="users.php">Users</a>
      <a class="btn light" href="cars/list.php">Cars</a>
      <a class="btn light" href="submissions/list.php">Submissions</a>
      <a class="btn light" href="payments/list.php">Payments</a>
      <a class="btn light" href="bookings/list.php">Bookings</a>
      <a class="btn light" href="messages/list.php">Messages</a>
      <a class="btn light" href="ratings/list.php">Ratings</a>
      <a class="btn danger" href="../public/logout.php">Logout</a>
    </div>
  </div>
</div>

<?php include "../includes/footer.php"; ?>