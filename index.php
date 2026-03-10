<?php
require_once "../config/constants.php";
require_once "../config/db.php";
?>
<!DOCTYPE html>
<html>
<head>
  <title><?php echo SITE_NAME; ?> | Home</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="page">

<?php include "../includes/navbar.php"; ?>

<div class="main">

<div class="container">

  <div class="hero">
    <div>
      <h1>Buy & Book Cars Easily</h1>
      <p>
        View available cars, book for 3 days, and contact admin for inquiries.
        Users can submit their car details to admin for approval.
      </p>
      <a class="btn" href="cars.php">Browse Cars</a>
    </div>
  </div>

  <h2>Latest Available Cars</h2>

  <div class="grid">

  <?php
  $sql = "SELECT c.*,
          (SELECT image_path FROM car_images WHERE car_id=c.id ORDER BY id ASC LIMIT 1) AS thumb
          FROM cars c
          WHERE c.status='available'
          ORDER BY c.id DESC
          LIMIT 8";

  $res = $conn->query($sql);

  if($res && $res->num_rows > 0){
      while($car = $res->fetch_assoc()){
          $thumb = $car['thumb'] ? "../" . ltrim($car['thumb'], '/') : "assets/img/no-car.jpg";
  ?>

  <div class="card car-card">
      <img class="thumb" src="<?php echo htmlspecialchars($thumb); ?>" alt="car">

      <div class="car-title">
          <?php echo htmlspecialchars($car['brand']." ".$car['model']); ?>
      </div>

      <div class="small">
          Year: <?php echo (int)$car['year']; ?> • 
          Location: <?php echo htmlspecialchars($car['location']); ?>
      </div>

      <div class="price">
          Rs <?php echo number_format((float)$car['price'],2); ?>
      </div>

      <span class="badge available">Available</span>

      <div style="margin-top:12px;">
          <a class="btn light" href="car-view.php?id=<?php echo (int)$car['id']; ?>">View</a>
      </div>
  </div>

  <?php
      }
  } else {
      echo "<div class='card'>No cars available yet.</div>";
  }
  ?>

  </div>

</div>

</div> <!-- main end -->

<div class="footer">
© <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>
</div>

</div> <!-- page end -->

<script src="assets/js/main.js"></script>

</body>
</html>