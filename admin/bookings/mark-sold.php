<?php
require_once "../../config/db.php";
require_once "../../config/auth.php";
requireAdmin();

$bookingId=(int)($_GET['id'] ?? 0);
if($bookingId<=0){ header("Location:list.php"); exit(); }

$conn->begin_transaction();
try{
  $b=$conn->prepare("SELECT * FROM bookings WHERE id=? FOR UPDATE");
  $b->bind_param("i",$bookingId);
  $b->execute();
  $bk=$b->get_result()->fetch_assoc();
  $b->close();

  if(!$bk || $bk['status']!=='active') throw new Exception("Invalid booking");

  $carId=(int)$bk['car_id'];
  $userId=(int)$bk['user_id'];

  $upB=$conn->prepare("UPDATE bookings SET status='completed', completed_at=NOW() WHERE id=?");
  $upB->bind_param("i",$bookingId);
  $upB->execute();
  $upB->close();

  $upC=$conn->prepare("UPDATE cars SET status='sold' WHERE id=?");
  $upC->bind_param("i",$carId);
  $upC->execute();
  $upC->close();

  $n=$conn->prepare("INSERT INTO notifications(user_id,title,message) VALUES(?,?,?)");
  $t="Car Sold";
  $m="Your booked car (ID #$carId) is marked as SOLD. Thank you!";
  $n->bind_param("iss",$userId,$t,$m);
  $n->execute();
  $n->close();

  $conn->commit();
}catch(Exception $e){
  $conn->rollback();
}
header("Location:list.php");
exit();