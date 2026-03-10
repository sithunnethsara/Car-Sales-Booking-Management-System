<?php
require_once "../config/db.php";
require_once "../config/auth.php";
requireUser();

$userId = currentUserId();
$bookingId = (int)($_GET['id'] ?? 0);
if($bookingId <= 0){ header("Location: dashboard.php"); exit(); }

$conn->begin_transaction();
try {
  // lock booking
  $b = $conn->prepare("SELECT * FROM bookings WHERE id=? AND user_id=? FOR UPDATE");
  $b->bind_param("ii", $bookingId, $userId);
  $b->execute();
  $booking = $b->get_result()->fetch_assoc();
  $b->close();

  if(!$booking || $booking['status'] !== 'active'){
    throw new Exception("No active booking");
  }

  $carId = (int)$booking['car_id'];

  // update booking
  $upB = $conn->prepare("UPDATE bookings SET status='cancelled', cancelled_at=NOW() WHERE id=?");
  $upB->bind_param("i", $bookingId);
  $upB->execute();
  $upB->close();

  // release car (only if this user holds it)
  $upC = $conn->prepare("
    UPDATE cars
    SET status='available', booked_by_user_id=NULL, booked_until=NULL
    WHERE id=? AND booked_by_user_id=?
  ");
  $upC->bind_param("ii", $carId, $userId);
  $upC->execute();
  $upC->close();

  // notification
  $n = $conn->prepare("INSERT INTO notifications(user_id,title,message) VALUES(?,?,?)");
  $title = "Booking Cancelled";
  $msg = "Your booking #$bookingId has been cancelled.";
  $n->bind_param("iss", $userId, $title, $msg);
  $n->execute();
  $n->close();

  $conn->commit();
  header("Location: dashboard.php");
  exit();
} catch(Exception $e){
  $conn->rollback();
  header("Location: dashboard.php");
  exit();
}