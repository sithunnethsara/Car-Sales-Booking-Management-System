<?php
require_once "../../config/db.php";
require_once "../../config/auth.php";
requireAdmin();

$id = (int)($_GET['id'] ?? 0);

// If user confirmed deletion
if(isset($_POST['confirm_delete'])){

    $stmt = $conn->prepare("DELETE FROM cars WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: list.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Delete Car</title>
<style>
body{font-family:Arial;background:#f4f4f4;}
.box{
  width:400px;
  margin:100px auto;
  background:#fff;
  padding:30px;
  text-align:center;
  border-radius:10px;
  box-shadow:0 5px 15px rgba(0,0,0,0.2);
}
.btn{
  padding:10px 20px;
  margin:10px;
  border:none;
  border-radius:5px;
  cursor:pointer;
}
.btn-danger{background:#e74c3c;color:white;}
.btn-cancel{background:#aaa;color:white;}
</style>
</head>
<body>

<div class="box">
<h2>Delete Car</h2>
<p>Are you sure you want to delete this car?</p>

<form method="POST">
    <button class="btn btn-danger" name="confirm_delete">Yes, Delete</button>
    <a class="btn btn-cancel" href="list.php">Cancel</a>
</form>
</div>

</body>
</html>