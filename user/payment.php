<?php
require_once "../config/db.php";
require_once "../config/auth.php";
requireUser();

$title = "Manual Payment";
$cssPath = "../public/assets/style.css";
include "../includes/header.php";
include "../includes/navbar.php";

$userId = currentUserId();
$submission_id = (int)($_GET['submission_id'] ?? 0);

$error = "";
$success = "";

$bank_name = "Commercial Bank";
$account_name = "Car Sale Lanka";
$account_number = "1234567890";
$package_name = "Car Listing";
$amount = 1500.00;

/* get submission */
$stmt = $conn->prepare("
    SELECT *
    FROM car_submissions
    WHERE id=? AND user_id=?
    LIMIT 1
");
$stmt->bind_param("ii", $submission_id, $userId);
$stmt->execute();
$submission = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$submission) {
    echo "<div class='container'><div class='error'>Invalid submission.</div></div>";
    include "../includes/footer.php";
    exit();
}

if ($submission['status'] !== 'approved_waiting_payment') {
    echo "<div class='container'><div class='error'>This submission is not ready for payment.</div></div>";
    include "../includes/footer.php";
    exit();
}

if (isset($_POST['submit'])) {

    if (!isset($_FILES['slip']) || $_FILES['slip']['error'] !== 0) {
        $error = "Please upload payment slip.";
    } else {

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['slip']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $error = "Only JPG, JPEG, PNG, and WEBP files are allowed.";
        } else {

            $uploadDir = "../uploads/payment_slips/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fileName = "slip_" . $submission_id . "_" . time() . "." . $ext;
            $target = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['slip']['tmp_name'], $target)) {

                $slipPath = "uploads/payment_slips/" . $fileName;

                /* check if payment already exists */
                $check = $conn->prepare("
                    SELECT id
                    FROM payments
                    WHERE submission_id=? AND user_id=?
                    LIMIT 1
                ");
                $check->bind_param("ii", $submission_id, $userId);
                $check->execute();
                $old = $check->get_result()->fetch_assoc();
                $check->close();

                if ($old) {
                    $up = $conn->prepare("
                        UPDATE payments
                        SET package_name=?,
                            amount=?,
                            payment_method='manual',
                            slip_image=?,
                            status='pending',
                            paid_at=NULL,
                            verified_at=NULL,
                            admin_note=NULL
                        WHERE id=?
                    ");
                    $up->bind_param("sdsi", $package_name, $amount, $slipPath, $old['id']);
                    $up->execute();
                    $up->close();
                } else {
                    $ins = $conn->prepare("
                        INSERT INTO payments
                        (submission_id, user_id, package_name, amount, payment_method, slip_image, status)
                        VALUES (?, ?, ?, ?, 'manual', ?, 'pending')
                    ");
                    $ins->bind_param("iisds", $submission_id, $userId, $package_name, $amount, $slipPath);
                    $ins->execute();
                    $ins->close();
                }

                /* update submission status */
                $up2 = $conn->prepare("
                    UPDATE car_submissions
                    SET status='payment_uploaded',
                        admin_note='Payment slip uploaded. Waiting for admin verification.'
                    WHERE id=?
                ");
                $up2->bind_param("i", $submission_id);
                $up2->execute();
                $up2->close();

                $success = "Payment slip uploaded successfully. Waiting for admin verification.";
            } else {
                $error = "Failed to upload payment slip.";
            }
        }
    }
}
?>

<div class="container" style="margin-top:20px; max-width:800px;">

    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
        <h2>Manual Payment</h2>
        <a class="btn light" href="my-submissions.php">Back</a>
    </div>

    <?php if($error){ ?>
        <div class="error" style="margin-top:15px;"><?php echo htmlspecialchars($error); ?></div>
    <?php } ?>

    <?php if($success){ ?>
        <div class="success" style="margin-top:15px;"><?php echo htmlspecialchars($success); ?></div>
    <?php } ?>

    <div class="card" style="margin-top:15px;">
        <h3><?php echo htmlspecialchars($submission['brand'] . " " . $submission['model']); ?></h3>
        <div class="small" style="margin-top:8px;">
            <b>Submission:</b> <?php echo htmlspecialchars($submission['title']); ?>
        </div>
        <div class="small" style="margin-top:8px;">
            <b>Status:</b> <?php echo htmlspecialchars($submission['status']); ?>
        </div>

        <hr style="margin:15px 0; border:none; border-top:1px solid #eee;">

        <p><b>Package:</b> <?php echo htmlspecialchars($package_name); ?></p>
        <p><b>Amount:</b> Rs <?php echo number_format($amount, 2); ?></p>
        <p><b>Payment Method:</b> Manual Bank Transfer</p>
        <p><b>Bank Name:</b> <?php echo htmlspecialchars($bank_name); ?></p>
        <p><b>Account Name:</b> <?php echo htmlspecialchars($account_name); ?></p>
        <p><b>Account Number:</b> <?php echo htmlspecialchars($account_number); ?></p>
    </div>

    <?php if(!$success){ ?>
    <form method="post" enctype="multipart/form-data" class="card" style="margin-top:15px; padding:18px;">
        <div class="row">
            <label>Upload Payment Slip / Screenshot</label>
            <input type="file" name="slip" class="input" required>
        </div>

        <div style="margin-top:14px;">
            <button type="submit" name="submit" class="btn primary">Submit Payment Slip</button>
        </div>
    </form>
    <?php } ?>

</div>

<?php include "../includes/footer.php"; ?>