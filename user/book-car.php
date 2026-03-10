<?php
require_once "../config/db.php";
require_once "../config/constants.php";
require_once "../config/auth.php";
requireUser();

$userId = currentUserId();
$carId = (int)($_GET['id'] ?? 0);
if($carId <= 0){ header("Location: ../public/cars.php"); exit(); }

$conn->begin_transaction();

try {
  // lock car row
  $stmt = $conn->prepare("SELECT id,status FROM cars WHERE id=? FOR UPDATE");
  $stmt->bind_param("i", $carId);
  $stmt->execute();
  $car = $stmt->get_result()->fetch_assoc();
  $stmt->close();

  if(!$car){ throw new Exception("Car not found"); }
  if($car['status'] !== 'available'){
    throw new Exception("Car not available");
  }

  // expires in 3 days
  $expiresAt = date("Y-m-d H:i:s", time() + (BOOKING_DAYS * 24 * 60 * 60));

  // insert booking
  $ins = $conn->prepare("INSERT INTO bookings(car_id,user_id,status,expires_at) VALUES(?,?, 'active', ?)");
  $ins->bind_param("iis", $carId, $userId, $expiresAt);
  $ins->execute();
  $bookingId = $ins->insert_id;
  $ins->close();

  // update car
  $upd = $conn->prepare("UPDATE cars SET status='booked', booked_by_user_id=?, booked_until=? WHERE id=?");
  $upd->bind_param("isi", $userId, $expiresAt, $carId);
  $upd->execute();
  $upd->close();

  // notify user
  $n = $conn->prepare("INSERT INTO notifications(user_id,title,message) VALUES(?,?,?)");
  $title = "Booking Confirmed";
  $msg = "You booked car ID #$carId until $expiresAt. Please purchase within " . BOOKING_DAYS . " days.";
  $n->bind_param("iss", $userId, $title, $msg);
  $n->execute();
  $n->close();

  $conn->commit();
  header("Location: dashboard.php");
  exit();

} catch(Exception $e){
  $conn->rollback();
  // simple redirect with message
  header("Location: ../public/car-view.php?id=".$carId);
  exit();
}
