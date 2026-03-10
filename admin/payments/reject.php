<?php
require_once "../../config/db.php";
require_once "../../config/auth.php";
requireAdmin();

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: list.php");
    exit();
}

$check = $conn->prepare("
    SELECT id, submission_id, status
    FROM payments
    WHERE id=?
    LIMIT 1
");
$check->bind_param("i", $id);
$check->execute();
$payment = $check->get_result()->fetch_assoc();
$check->close();

if ($payment && $payment['status'] === 'pending') {

    $stmt = $conn->prepare("
        UPDATE payments
        SET status='failed',
            paid_at=NULL,
            verified_at=NOW(),
            admin_note='Payment slip rejected. Please upload a valid payment slip.'
        WHERE id=?
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("
        UPDATE car_submissions
        SET status='approved_waiting_payment',
            admin_note='Payment was rejected. Please upload a valid payment slip.'
        WHERE id=?
    ");
    $stmt->bind_param("i", $payment['submission_id']);
    $stmt->execute();
    $stmt->close();
}

header("Location: list.php");
exit();