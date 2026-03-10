<?php
require_once "../config/constants.php";
require_once "../config/db.php";
session_start();

$msg = "";
$error = "";

if(isset($_POST['register'])){
  $name  = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $pass1 = $_POST['password'] ?? '';
  $pass2 = $_POST['confirm_password'] ?? '';

  if($name=='' || $email=='' || $pass1=='' || $pass2==''){
    $error = "Please fill all required fields.";
  } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    $error = "Invalid email address.";
  } elseif($pass1 !== $pass2){
    $error = "Passwords do not match.";
  } elseif(strlen($pass1) < 6){
    $error = "Password must be at least 6 characters.";
  } else {
    $stmt = $conn->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows > 0){
      $error = "Email already registered.";
    } else {
      $hash = password_hash($pass1, PASSWORD_DEFAULT);
      $ins = $conn->prepare("INSERT INTO users(name,email,phone,password_hash) VALUES(?,?,?,?)");
      $ins->bind_param("ssss", $name, $email, $phone, $hash);
      if($ins->execute()){
        $msg = "Registration successful. Please login.";
      } else {
        $error = "Registration failed. Try again.";
      }
      $ins->close();
    }
    $stmt->close();
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Register | <?php echo SITE_NAME; ?></title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include "../includes/navbar.php"; ?>

<div class="container">
  <form class="card form" method="POST">
    <h2>Create Account</h2>

    <?php if($error) echo "<div class='error'>".htmlspecialchars($error)."</div>"; ?>
    <?php if($msg) echo "<div class='success'>".htmlspecialchars($msg)."</div>"; ?>

    <div class="row">
      <label>Full Name *</label>
      <input class="input" type="text" name="name" required>
    </div>

    <div class="row">
      <label>Email *</label>
      <input class="input" type="email" name="email" required>
    </div>

    <div class="row">
      <label>Phone</label>
      <input class="input" type="text" name="phone">
    </div>

    <div class="row">
      <label>Password *</label>
      <input class="input" type="password" name="password" required>
    </div>

    <div class="row">
      <label>Confirm Password *</label>
      <input class="input" type="password" name="confirm_password" required>
    </div>

    <button class="btn primary" type="submit" name="register">Register</button>
    <a class="btn light" href="login.php" style="margin-left:8px;">Login</a>
  </form>
</div>

</body>
</html>