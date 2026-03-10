<?php
require_once __DIR__ . "/../config/db.php";

// expire active bookings
// 1) set bookings expired
$conn->query("
  UPDATE bookings
  SET status='expired'
  WHERE status='active' AND expires_at < NOW()
");

// 2) release cars that are booked but expired
$conn->query("
  UPDATE cars
  SET status='available', booked_by_user_id=NULL, booked_until=NULL
  WHERE status='booked' AND booked_until < NOW()
");

echo "Expired bookings released: " . date("Y-m-d H:i:s");