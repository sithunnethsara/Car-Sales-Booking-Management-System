<?php
require_once "../config/db.php";
require_once "../config/constants.php";
require_once "../config/auth.php";
requireUser();

$title = "Dashboard | " . SITE_NAME;
$cssPath = "../public/assets/style.css";
include "../includes/header.php";
include "../includes/navbar.php";

$userId = currentUserId();

// User info
$uStmt = $conn->prepare("SELECT id, name, email, phone, created_at FROM users WHERE id=? LIMIT 1");
$uStmt->bind_param("i", $userId);
$uStmt->execute();
$user = $uStmt->get_result()->fetch_assoc();
$uStmt->close();

// Latest active booking
$bStmt = $conn->prepare("
  SELECT b.*, c.brand, c.model, c.year, c.price, c.location, c.status AS car_status
  FROM bookings b
  JOIN cars c ON c.id = b.car_id
  WHERE b.user_id = ? AND b.status = 'active'
  ORDER BY b.id DESC
  LIMIT 1
");
$bStmt->bind_param("i", $userId);
$bStmt->execute();
$activeBooking = $bStmt->get_result()->fetch_assoc();
$bStmt->close();
?>

<div class="container" style="margin-top:16px;">
  <div class="card">
    <h2>My Profile</h2>
    <div class="small">Name: <b><?php echo htmlspecialchars($user['name']); ?></b></div>
    <div class="small">Email: <?php echo htmlspecialchars($user['email']); ?></div>
    <div class="small">Phone: <?php echo htmlspecialchars($user['phone'] ?? ''); ?></div>
  </div>

  <div class="grid" style="grid-template-columns: 1fr 1fr;">
    
    <div class="card">
      <h3>Active Booking</h3>

      <?php if($activeBooking){ ?>
        <div class="small" style="margin-top:8px;">
          Car: <b><?php echo htmlspecialchars($activeBooking['brand'] . " " . $activeBooking['model']); ?></b>
        </div>
        <div class="small">Expires at: <b><?php echo htmlspecialchars($activeBooking['expires_at']); ?></b></div>
        <div class="small">Price: Rs <?php echo number_format((float)$activeBooking['price'], 2); ?></div>

        <div style="margin-top:12px;">
          <a class="btn light" href="../public/car-view.php?id=<?php echo (int)$activeBooking['car_id']; ?>">View Car</a>
          <a class="btn danger" href="cancel-booking.php?id=<?php echo (int)$activeBooking['id']; ?>" style="margin-left:8px;">Cancel</a>
        </div>
      <?php } else { ?>
        <div class="small" style="margin-top:8px;">No active booking.</div>
        <a class="btn primary" style="margin-top:10px;display:inline-block;" href="../public/cars.php">Browse Cars</a>
      <?php } ?>
    </div>

    <div class="card">
      <h3>Quick Links</h3>
      <div style="margin-top:10px;display:flex;gap:10px;flex-wrap:wrap;">
        <a class="btn light" href="my-bookings.php">My Bookings</a>
        <a class="btn light" href="messages.php">Message Admin</a>
        <a class="btn light" href="submit-car.php">Sell My Car</a>
        <a class="btn light" href="my-submissions.php">My Submissions</a>
        <a class="btn light" href="ratings.php">Rate Website</a>
        <a class="btn light" href="notifications.php">Notifications</a>
      </div>
    </div>

  </div>
</div>

<?php include "../includes/footer.php"; ?>