<?php
require_once "../config/constants.php";
require_once "../config/db.php";
session_start();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: cars.php"); exit(); }

/* ===== Fetch Car ===== */
$stmt = $conn->prepare("SELECT * FROM cars WHERE id=? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$car = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$car) { header("Location: cars.php"); exit(); }

/* ===== Fetch Images ===== */
$imgs = [];
$imgStmt = $conn->prepare("SELECT image_path FROM car_images WHERE car_id=? ORDER BY id ASC");
$imgStmt->bind_param("i", $id);
$imgStmt->execute();
$imgRes = $imgStmt->get_result();
while ($r = $imgRes->fetch_assoc()) {
  if (!empty($r['image_path'])) $imgs[] = $r['image_path'];
}
$imgStmt->close();

/* ===== Fields ===== */
$status = $car['status'] ?? 'available';
$bookedUntil = $car['booked_until'] ?? '';
$desc = trim($car['description'] ?? '');
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars(($car['brand'] ?? '') . " " . ($car['model'] ?? '')); ?> | <?php echo SITE_NAME; ?></title>
  <link rel="stylesheet" href="assets/style.css">
</head>

<body>
<?php include "../includes/navbar.php"; ?>

<div class="container" style="margin-top:16px;">

  <div class="card">
    <h2><?php echo htmlspecialchars(($car['brand'] ?? '-') . " " . ($car['model'] ?? '-')); ?></h2>

    <div class="small">
      Year: <?php echo (int)($car['year'] ?? 0); ?> •
      Location: <?php echo htmlspecialchars($car['location'] ?? '-'); ?> •
      Condition: <?php echo htmlspecialchars($car['car_condition'] ?? '-'); ?>
    </div>

    <!-- ✅ Description (PRICE එකට උඩින්) -->
    <div style="margin-top:14px;">
      <h3 style="margin:0 0 6px;">Description</h3>
      <p class="small" style="margin:0;">
        <?php
        echo $desc !== ''
          ? nl2br(htmlspecialchars($desc))
          : "No description available.";
        ?>
      </p>
    </div>

    <!-- ✅ Price -->
    <div class="price" style="margin-top:12px;">
      Rs <?php echo number_format((float)($car['price'] ?? 0), 2); ?>
    </div>

    <!-- ✅ Status + Booking -->
    <?php if ($status === 'available') { ?>
      <div class="success" style="margin-top:12px;">This car is available.</div>

      <?php if (isset($_SESSION['user_id'])) { ?>
        <a class="btn primary"
           href="<?php echo str_replace('public/', 'user/', BASE_URL); ?>book-car.php?id=<?php echo $id; ?>"
           style="margin-top:10px;display:inline-block;">
          Book Now
        </a>
      <?php } else { ?>
        <div class="error" style="margin-top:12px;">Please login to book this car.</div>
        <a class="btn primary" href="login.php" style="margin-top:10px;display:inline-block;">Login</a>
      <?php } ?>

    <?php } elseif ($status === 'booked') { ?>
      <div class="error" style="margin-top:12px;">
        Already booked.
        <?php if (!empty($bookedUntil)) { ?>
          Available again after: <b><?php echo htmlspecialchars($bookedUntil); ?></b>
        <?php } ?>
      </div>

    <?php } elseif ($status === 'sold') { ?>
      <div class="error" style="margin-top:12px;">Sold out.</div>

    <?php } else { ?>
      <div class="error" style="margin-top:12px;">Status: <?php echo htmlspecialchars($status); ?></div>
    <?php } ?>
  </div>

  <h3 style="margin:16px 0 10px;">Images</h3>

  <div class="grid">
    <?php
    if (count($imgs) > 0) {
      foreach ($imgs as $p) {
        $src = "../" . ltrim($p, "/");
        echo "<div class='card'>
                <img class='thumb' style='height:240px;object-fit:cover;width:100%;border-radius:10px;'
                     src='" . htmlspecialchars($src) . "'
                     alt='car'>
              </div>";
      }
    } else {
      echo "<div class='card'>No images uploaded.</div>";
    }
    ?>
  </div>

</div>
</body>
</html>