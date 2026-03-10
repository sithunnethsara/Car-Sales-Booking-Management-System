<?php
require_once "../../config/db.php";
require_once "../../config/constants.php";
require_once "../../config/auth.php";
requireAdmin();

$title = "Add Car";
$cssPath = "../../public/assets/style.css";
include "../../includes/header.php";

$ok=""; 
$err="";

if(isset($_POST['save'])){

  $titleCar = trim($_POST['title'] ?? '');
  $brand    = trim($_POST['brand'] ?? '');
  $model    = trim($_POST['model'] ?? '');
  $year     = (int)($_POST['year'] ?? 0);
  $price    = (float)($_POST['price'] ?? 0);
  $location = trim($_POST['location'] ?? '');
  $mileage  = (int)($_POST['mileage'] ?? 0);
  $cond     = trim($_POST['car_condition'] ?? 'used');
  $desc     = trim($_POST['description'] ?? '');

  // ✅ validate condition
  $allowedCond = ['used','brand_new','modified'];
  if(!in_array($cond, $allowedCond, true)){
    $cond = 'used';
  }

  if($brand=='' || $model=='' || $year<=0 || $price<=0 || $location==''){
    $err = "Fill required fields.";
  } else {

    $adminId = (int) currentAdminId();

    // ✅ correct bind_param types
    $stmt = $conn->prepare("
      INSERT INTO cars
      (title, brand, model, year, price, location, mileage, car_condition, description, status, created_by_admin_id)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'available', ?)
    ");

    // types: title(s) brand(s) model(s) year(i) price(d) location(s) mileage(i) cond(s) desc(s) adminId(i)
    $stmt->bind_param(
      "sssidsissi",
      $titleCar, $brand, $model, $year, $price, $location, $mileage, $cond, $desc, $adminId
    );

    if($stmt->execute()){
      $carId = (int)$stmt->insert_id;
      $stmt->close();

      // ✅ upload folder (make sure ends with /)
      $uploadDir = rtrim(UPLOAD_CAR_PATH, "/") . "/";
      if(!is_dir($uploadDir)){
        mkdir($uploadDir, 0777, true);
      }

      // ✅ upload images
      if(isset($_FILES['images']) && is_array($_FILES['images']['name'])){
        $allowedExt = ['jpg','jpeg','png','webp'];

        $count = count($_FILES['images']['name']);
        for($i=0; $i<$count; $i++){

          if($_FILES['images']['error'][$i] !== UPLOAD_ERR_OK) continue;

          $tmp  = $_FILES['images']['tmp_name'][$i];
          $orig = $_FILES['images']['name'][$i];

          $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
          if(!in_array($ext, $allowedExt, true)) continue;

          // ✅ unique file name
          $new = "car_{$carId}_" . uniqid("", true) . "_{$i}." . $ext;
          $abs = $uploadDir . $new;

          if(move_uploaded_file($tmp, $abs)){
            $rel = "uploads/cars/" . $new;

            $img = $conn->prepare("INSERT INTO car_images (car_id, image_path) VALUES (?, ?)");
            $img->bind_param("is", $carId, $rel);
            $img->execute();
            $img->close();
          }
        }
      }

      $ok = "Car added successfully.";
    } else {
      $err = "Failed: " . $stmt->error;
      $stmt->close();
    }
  }
}
?>

<div class="container" style="margin-top:16px;">
  <div class="card form">
    <h2>Add Car</h2>

    <?php if($err) echo "<div class='error'>".htmlspecialchars($err)."</div>"; ?>
    <?php if($ok)  echo "<div class='success'>".htmlspecialchars($ok)."</div>"; ?>

    <form method="POST" enctype="multipart/form-data">
      <div class="row"><label>Title</label><input class="input" name="title" value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>"></div>

      <div class="row"><label>Brand *</label><input class="input" name="brand" required value="<?php echo htmlspecialchars($_POST['brand'] ?? ''); ?>"></div>

      <div class="row"><label>Model *</label><input class="input" name="model" required value="<?php echo htmlspecialchars($_POST['model'] ?? ''); ?>"></div>

      <div class="row"><label>Year *</label><input class="input" type="number" name="year" required value="<?php echo htmlspecialchars($_POST['year'] ?? ''); ?>"></div>

      <div class="row"><label>Price *</label><input class="input" type="number" step="0.01" name="price" required value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>"></div>

      <div class="row"><label>Location *</label><input class="input" name="location" required value="<?php echo htmlspecialchars($_POST['location'] ?? ''); ?>"></div>

      <div class="row"><label>Mileage</label><input class="input" type="number" name="mileage" value="<?php echo htmlspecialchars($_POST['mileage'] ?? ''); ?>"></div>

      <div class="row">
        <label>Condition</label>
        <select name="car_condition">
          <option value="used" <?php if(($cond ?? '')==='used') echo "selected"; ?>>Used</option>
          <option value="brand_new" <?php if(($cond ?? '')==='brand_new') echo "selected"; ?>>Brand New</option>
          <option value="modified" <?php if(($cond ?? '')==='modified') echo "selected"; ?>>Modified</option>
        </select>
      </div>

      <div class="row"><label>Description</label>
        <textarea class="input" name="description" rows="5"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
      </div>

      <div class="row"><label>Images</label><input class="input" type="file" name="images[]" multiple accept="image/*"></div>

      <button class="btn primary" name="save">Save</button>
      <a class="btn light" href="list.php" style="margin-left:8px;">Back</a>
    </form>
  </div>
</div>

<?php include "../../includes/footer.php"; ?>