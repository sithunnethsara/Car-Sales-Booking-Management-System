<?php
require_once "../config/db.php";
require_once "../config/auth.php";
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if($id <= 0){ header("Location: users.php"); exit(); }

// prevent deleting your own account
$myId = (int)($_SESSION['admin_id'] ?? $_SESSION['user_id'] ?? 0);
if($myId > 0 && $id === $myId){
  header("Location: users.php?err=self");
  exit();
}

// prevent deleting admins
$stmt = $conn->prepare("SELECT role FROM users WHERE id=? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$u = $stmt->get_result()->fetch_assoc();
$stmt->close();

if(!$u){ header("Location: users.php"); exit(); }

if(($u['role'] ?? 'user') === 'admin'){
  header("Location: users.php?err=admin");
  exit();
}

// delete user
$del = $conn->prepare("DELETE FROM users WHERE id=? LIMIT 1");
$del->bind_param("i", $id);
$del->execute();
$del->close();

header("Location: users.php?ok=deleted");
exit();