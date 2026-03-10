<?php
require_once "../../config/db.php";
require_once "../../config/auth.php";
requireAdmin();

$submissionId = (int)($_GET['submission_id'] ?? 0);

if ($submissionId <= 0) {
    die("Invalid submission ID.");
}

$check = $conn->prepare("
    SELECT id, slip_image
    FROM payments
    WHERE submission_id=? AND status='paid'
    LIMIT 1
");
$check->bind_param("i", $submissionId);
$check->execute();
$paidPayment = $check->get_result()->fetch_assoc();
$check->close();

if (!$paidPayment) {
    die("Payment not confirmed.");
}

if (empty($paidPayment['slip_image'])) {
    die("Cannot publish without uploaded payment slip.");
}

$stmt = $conn->prepare("
    SELECT *
    FROM car_submissions
    WHERE id=? AND status='payment_uploaded'
    LIMIT 1
");
$stmt->bind_param("i", $submissionId);
$stmt->execute();
$submission = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$submission) {
    die("Submission not found or not ready for publishing.");
}

$dup = $conn->prepare("
    SELECT id
    FROM cars
    WHERE title=? AND brand=? AND model=? AND year=? AND price=? AND location=?
    LIMIT 1
");
$dup->bind_param(
    "sssids",
    $submission['title'],
    $submission['brand'],
    $submission['model'],
    $submission['year'],
    $submission['price'],
    $submission['location']
);
$dup->execute();
$existingCar = $dup->get_result()->fetch_assoc();
$dup->close();

if (!$existingCar) {
    $insert = $conn->prepare("
        INSERT INTO cars
        (title, brand, model, year, price, location, mileage, car_condition, description, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'available')
    ");
    $insert->bind_param(
        "sssidsiss",
        $submission['title'],
        $submission['brand'],
        $submission['model'],
        $submission['year'],
        $submission['price'],
        $submission['location'],
        $submission['mileage'],
        $submission['car_condition'],
        $submission['description']
    );
    $insert->execute();
    $carId = $insert->insert_id;
    $insert->close();

    $img = $conn->prepare("
        SELECT image_path
        FROM submission_images
        WHERE submission_id=?
    ");
    $img->bind_param("i", $submissionId);
    $img->execute();
    $imgRes = $img->get_result();

    while ($row = $imgRes->fetch_assoc()) {
        $ci = $conn->prepare("
            INSERT INTO car_images (car_id, image_path)
            VALUES (?, ?)
        ");
        $ci->bind_param("is", $carId, $row['image_path']);
        $ci->execute();
        $ci->close();
    }
    $img->close();
}

$update = $conn->prepare("
    UPDATE car_submissions
    SET status='published',
        admin_note='Payment verified and car published successfully.'
    WHERE id=?
");
$update->bind_param("i", $submissionId);
$update->execute();
$update->close();

header("Location: ../submissions/list.php");
exit();