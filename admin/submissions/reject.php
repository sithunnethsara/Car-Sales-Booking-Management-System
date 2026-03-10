<?php
require_once "../../config/db.php";
require_once "../../config/auth.php";
requireAdmin();

$id = (int)($_GET['id'] ?? 0);

if($id <= 0){
    header("Location: list.php");
    exit();
}

$stmt = $conn->prepare("
UPDATE car_submissions
SET status='rejected',
    admin_note='Your submission was rejected by admin.'
WHERE id=? AND status='pending'
");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: list.php");
exit();