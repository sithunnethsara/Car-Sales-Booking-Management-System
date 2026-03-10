<?php
require_once "../config/db.php";
require_once "../config/auth.php";
requireUser();

$title = "My Bookings";
$cssPath = "../public/assets/style.css";
include "../includes/header.php";
include "../includes/navbar.php";

$userId = currentUserId();

$stmt = $conn->prepare("
  SELECT b.*, c.brand, c.model, c.year, c.price, c.location
  FROM bookings b
  JOIN cars c ON c.id=b.car_id
  WHERE b.user_id=?
  ORDER BY b.id DESC
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$res = $stmt->get_result();
?>

<div class="container" style="margin-top:16px;">

  <!-- Title + Back Button -->
  <div style="display:flex;justify-content:space-between;align-items:center;">
    <h2>My Bookings</h2>

    <a class="btn light" href="dashboard.php">
      Back
    </a>
  </div>

  <div class="grid">
    <?php while($r = $res->fetch_assoc()){ ?>
      <div class="card">
        <div class="car-title">
          <?php echo htmlspecialchars($r['brand']." ".$r['model']); ?>
        </div>

        <div class="small">
          Year: <?php echo (int)$r['year']; ?> • 
          <?php echo htmlspecialchars($r['location']); ?>
        </div>

        <div class="small">
          Status: <b><?php echo htmlspecialchars($r['status']); ?></b>
        </div>

        <div class="small">
          Booked: <?php echo htmlspecialchars($r['booked_at']); ?>
        </div>

        <div class="small">
          Expires: <?php echo htmlspecialchars($r['expires_at']); ?>
        </div>

        <div class="price">
          Rs <?php echo number_format((float)$r['price'],2); ?>
        </div>

        <div style="margin-top:12px;">
          <a class="btn light" href="../public/car-view.php?id=<?php echo (int)$r['car_id']; ?>">View</a>

          <?php if($r['status']==='active'){ ?>
            <a class="btn danger"
               onclick="return confirm('Cancel this booking?')"
               href="cancel-booking.php?id=<?php echo (int)$r['id']; ?>"
               style="margin-left:8px;">
               Cancel
            </a>
          <?php } ?>
        </div>
      </div>
    <?php } ?>
  </div>

</div>

<?php
$stmt->close();
include "../includes/footer.php";
?>
