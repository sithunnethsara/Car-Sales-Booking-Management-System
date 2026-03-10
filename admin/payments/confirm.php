<?php
require_once "../../config/db.php";
require_once "../../config/auth.php";
requireAdmin();

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    $check = $conn->prepare("
        SELECT id, status, slip_image
        FROM payments
        WHERE id=?
        LIMIT 1
    ");
    $check->bind_param("i", $id);
    $check->execute();
    $payment = $check->get_result()->fetch_assoc();
    $check->close();

    if ($payment && $payment['status'] === 'pending' && !empty($payment['slip_image'])) {
        $stmt = $conn->prepare("
            UPDATE payments
            SET status='paid',
                paid_at=NOW(),
                verified_at=NOW(),
                admin_note=NULL
            WHERE id=?
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
}

header("Location: list.php");
exit();