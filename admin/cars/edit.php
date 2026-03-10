<?php
require_once "../../config/db.php";
require_once "../../config/auth.php";
requireAdmin();

$id=(int)($_GET['id'] ?? 0);
if($id<=0){ header("Location:list.php"); exit(); }

$title="Edit Car";
$cssPath="../../public/assets/style.css";
include "../../includes/header.php";

$carStmt=$conn->prepare("SELECT * FROM cars WHERE id=? LIMIT 1");
$carStmt->bind_param("i",$id);
$carStmt->execute();
$car=$carStmt->get_result()->fetch_assoc();
$carStmt->close();
if(!$car){ header("Location:list.php"); exit(); }

$ok=""; $err="";

if(isset($_POST['update'])){
  $price=(float)($_POST['price'] ?? $car['price']);
  $location=trim($_POST['location'] ?? $car['location']);
  $status=trim($_POST['status'] ?? $car['status']);
  $desc=trim($_POST['description'] ?? $car['description']);

  $stmt=$conn->prepare("UPDATE cars SET price=?, location=?, status=?, description=?, updated_at=NOW() WHERE id=?");
  $stmt->bind_param("dsssi",$price,$location,$status,$desc,$id);
  if($stmt->execute()) $ok="Updated.";
  else $err="Failed.";
  $stmt->close();

  // reload
  $carStmt=$conn->prepare("SELECT * FROM cars WHERE id=? LIMIT 1");
  $carStmt->bind_param("i",$id);
  $carStmt->execute();
  $car=$carStmt->get_result()->fetch_assoc();
  $carStmt->close();
}
?>
<div class="container" style="margin-top:16px;">
  <div class="card form">
    <h2>Edit Car</h2>
    <?php if($err) echo "<div class='error'>".htmlspecialchars($err)."</div>"; ?>
    <?php if($ok)  echo "<div class='success'>".htmlspecialchars($ok)."</div>"; ?>

    <form method="POST">
      <div class="row"><label>Car</label>
        <input class="input" value="<?php echo htmlspecialchars($car['brand']." ".$car['model']); ?>" disabled>
      </div>
      <div class="row"><label>Price</label>
        <input class="input" type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($car['price']); ?>">
      </div>
      <div class="row"><label>Location</label>
        <input class="input" name="location" value="<?php echo htmlspecialchars($car['location']); ?>">
      </div>
      <div class="row"><label>Status</label>
        <select name="status">
          <?php foreach(['available','booked','sold','hidden'] as $s){ ?>
            <option value="<?php echo $s; ?>" <?php if($car['status']===$s) echo "selected"; ?>>
              <?php echo strtoupper($s); ?>
            </option>
          <?php } ?>
        </select>
      </div>
      <div class="row"><label>Description</label>
        <textarea class="input" name="description" rows="5"><?php echo htmlspecialchars($car['description'] ?? ''); ?></textarea>
      </div>

      <button class="btn primary" name="update">Update</button>
      <a class="btn light" href="list.php" style="margin-left:8px;">Back</a>
    </form>
  </div>
</div>
<?php include "../../includes/footer.php"; ?>