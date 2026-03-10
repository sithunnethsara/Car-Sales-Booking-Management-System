<?php
require_once "../config/constants.php";
require_once "../config/db.php";
session_start();

/* ✅ LOGIN REQUIRED */
if(!isset($_SESSION['user_id'])){
  header("Location: login.php?msg=login_required&redirect=cars.php");
  exit();
}

// Filters
$brand = trim($_GET['brand'] ?? '');
$model = trim($_GET['model'] ?? '');
$year  = trim($_GET['year'] ?? '');
$loc   = trim($_GET['location'] ?? '');
$cond  = trim($_GET['condition'] ?? ''); // brand_new/used/modified

$sql = "SELECT c.*,
        (SELECT image_path FROM car_images WHERE car_id=c.id ORDER BY id ASC LIMIT 1) AS thumb
        FROM cars c
        WHERE c.status IN ('available','booked','sold')";

$params = [];
$types = "";

if($brand !== ""){
  $sql .= " AND c.brand LIKE ?";
  $params[] = "%$brand%";
  $types .= "s";
}
if($model !== ""){
  $sql .= " AND c.model LIKE ?";
  $params[] = "%$model%";
  $types .= "s";
}
if($year !== ""){
  $sql .= " AND c.year = ?";
  $params[] = (int)$year;
  $types .= "i";
}
if($loc !== ""){
  $sql .= " AND c.location LIKE ?";
  $params[] = "%$loc%";
  $types .= "s";
}
if($cond !== ""){
  $sql .= " AND c.car_condition = ?";
  $params[] = $cond;
  $types .= "s";
}

$sql .= " ORDER BY FIELD(c.status,'available','booked','sold'), c.id DESC";

$stmt = $conn->prepare($sql);
if(!empty($params)){
  $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$res = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Cars | <?php echo SITE_NAME; ?></title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include "../includes/navbar.php"; ?>

<div class="container">

  <h2 style="margin-top:16px;">Cars</h2>

  <form class="filters" method="GET">
    <input class="input" type="text" name="brand" placeholder="Brand" value="<?php echo htmlspecialchars($brand); ?>">
    <input class="input" type="text" name="model" placeholder="Model" value="<?php echo htmlspecialchars($model); ?>">
    <input class="input" type="number" name="year" placeholder="Year" value="<?php echo htmlspecialchars($year); ?>">
    <input class="input" type="text" name="location" placeholder="Location" value="<?php echo htmlspecialchars($loc); ?>">

    <select name="condition">
      <option value="">Any Condition</option>
      <option value="brand_new" <?php if($cond==='brand_new') echo "selected"; ?>>Brand New</option>
      <option value="used" <?php if($cond==='used') echo "selected"; ?>>Used</option>
      <option value="modified" <?php if($cond==='modified') echo "selected"; ?>>Modified</option>
    </select>

    <button class="btn primary" type="submit">Filter</button>
    <a class="btn light" href="cars.php">Reset</a>
  </form>

  <div class="grid">
    <?php
    if($res && $res->num_rows > 0){
      while($car = $res->fetch_assoc()){
        $thumb = $car['thumb'] ? "../" . ltrim($car['thumb'], '/') : "assets/img/no-car.jpg";
        $status = $car['status'];

        $badgeClass = $status;
        $badgeText = strtoupper($status);
        if($status === 'available'){ $badgeText = "AVAILABLE"; }
        if($status === 'booked'){ $badgeText = "BOOKED"; }
        if($status === 'sold'){ $badgeText = "SOLD OUT"; }
        ?>
        <div class="card car-card">
          <img class="thumb" src="<?php echo htmlspecialchars($thumb); ?>" alt="car">
          <div class="car-title"><?php echo htmlspecialchars($car['brand']." ".$car['model']); ?></div>
          <div class="small">Year: <?php echo (int)$car['year']; ?> • <?php echo htmlspecialchars($car['location']); ?></div>
          <div class="price">Rs <?php echo number_format((float)$car['price'],2); ?></div>

          <span class="badge <?php echo htmlspecialchars($badgeClass); ?>"><?php echo htmlspecialchars($badgeText); ?></span>

          <div style="margin-top:12px;">
            <a class="btn light" href="car-view.php?id=<?php echo (int)$car['id']; ?>">View</a>
          </div>
        </div>
        <?php
      }
    } else {
      echo "<div class='card'>No cars found.</div>";
    }
    $stmt->close();
    ?>
  </div>

</div>

</body>
</html>