<?php
require_once "../../config/db.php";
require_once "../../config/auth.php";
requireAdmin();

$title="Manage Cars";
$cssPath="../../public/assets/style.css";
include "../../includes/header.php";

$res = $conn->query("SELECT * FROM cars ORDER BY id DESC");
?>

<div class="container" style="margin-top:16px;">

  <!-- Title + Back Button -->
  <div style="display:flex;justify-content:space-between;align-items:center;">
    <h2>Cars</h2>

    <a class="btn light" href="../dashboard.php">
      Back
    </a>
  </div>

  <a class="btn primary" href="add.php">+ Add Car</a>

  <div class="grid" style="margin-top:12px;">
    <?php while($c=$res->fetch_assoc()){ ?>
      <div class="card">
        <div class="car-title">
          <?php echo htmlspecialchars($c['brand']." ".$c['model']); ?>
        </div>

        <div class="small">
          Status: <b><?php echo htmlspecialchars($c['status']); ?></b>
        </div>

        <div class="small">
          Year: <?php echo (int)$c['year']; ?> • 
          <?php echo htmlspecialchars($c['location']); ?>
        </div>

        <div class="price">
          Rs <?php echo number_format((float)$c['price'],2); ?>
        </div>

        <div style="margin-top:12px;">
          <a class="btn light" href="edit.php?id=<?php echo (int)$c['id']; ?>">Edit</a>

          <a class="btn danger"
             onclick="return confirm('Delete this car?')"
             href="delete.php?id=<?php echo (int)$c['id']; ?>"
             style="margin-left:8px;">
             Delete
          </a>
        </div>

      </div>
    <?php } ?>
  </div>

</div>

<?php include "../../includes/footer.php"; ?>