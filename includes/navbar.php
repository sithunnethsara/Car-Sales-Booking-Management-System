<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . "/../config/constants.php";

$currentPage = basename($_SERVER['PHP_SELF']);
$userBase  = str_replace('public/', 'user/', BASE_URL);
$adminBase = str_replace('public/', 'admin/', BASE_URL);
?>
<div class="navbar">
  <div class="container wrap">
    <a class="logo" href="<?php echo BASE_URL; ?>index.php"><?php echo SITE_NAME; ?></a>

    <div class="nav-links">
      <?php if (!isset($_SESSION['user_id'])) { ?>

        <a href="<?php echo BASE_URL; ?>login.php">Login</a>
        <a href="<?php echo BASE_URL; ?>register.php">Register</a>

      <?php } else { ?>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') { ?>
          <a href="<?php echo BASE_URL; ?>index.php">Home</a>
          <a href="<?php echo $adminBase; ?>dashboard.php">Admin</a>
          <a href="<?php echo BASE_URL; ?>logout.php">Logout</a>
        <?php } else { ?>
          <a href="<?php echo BASE_URL; ?>index.php">Home</a>
          <a href="<?php echo $userBase; ?>dashboard.php">Profile</a>
          <a href="<?php echo BASE_URL; ?>logout.php">Logout</a>
        <?php } ?>

      <?php } ?>
    </div>
  </div>
</div>