<?php
require_once "../../config/db.php";
require_once "../../config/auth.php";
requireAdmin();

$title="Bookings";
$cssPath="../../public/assets/style.css";
include "../../includes/header.php";

$res=$conn->query("
  SELECT b.*, u.name AS user_name, c.brand, c.model, c.status AS car_status
  FROM bookings b
  JOIN users u ON u.id=b.user_id
  JOIN cars c ON c.id=b.car_id
  ORDER BY b.id DESC
");
?>

<div class="container" style="margin-top:16px;">

  <!-- Title + Back Button -->
  <div style="display:flex;justify-content:space-between;align-items:center;">
    <h2>Bookings</h2>

    <a class="btn light" href="../dashboard.php">
     Back
    </a>
  </div>

  <div style="margin-bottom:10px;">
    <a class="btn light" href="release-expired.php">Release Expired Now</a>
  </div>

  <div class="grid">
    <?php while($b=$res->fetch_assoc()){ ?>
      <div class="card">

        <div class="car-title">
          <?php echo htmlspecialchars($b['brand']." ".$b['model']); ?>
        </div>

        <div class="small">
          User: <?php echo htmlspecialchars($b['user_name']); ?>
        </div>

        <div class="small">
          Booking status: <b><?php echo htmlspecialchars($b['status']); ?></b>
        </div>

        <div class="small">
          Expires: <?php echo htmlspecialchars($b['expires_at']); ?>
        </div>

        <div class="small">
          Car status: <?php echo htmlspecialchars($b['car_status']); ?>
        </div>

        <?php if($b['status']==='active'){ ?>
          <div style="margin-top:12px;">
            <a class="btn primary"
               onclick="return confirm('Mark this car as sold?')"
               href="mark-sold.php?id=<?php echo (int)$b['id']; ?>">
               Mark Sold
            </a>
          </div>
        <?php } ?>

      </div>
    <?php } ?>
  </div>

</div>

<?php include "../../includes/footer.php"; ?>