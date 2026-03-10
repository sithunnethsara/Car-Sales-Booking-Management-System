<?php
require_once "../../config/db.php";
require_once "../../config/auth.php";
requireAdmin();

$conn->query("UPDATE bookings SET status='expired' WHERE status='active' AND expires_at < NOW()");
$conn->query("UPDATE cars SET status='available', booked_by_user_id=NULL, booked_until=NULL WHERE status='booked' AND booked_until < NOW()");

header("Location:list.php");
exit();