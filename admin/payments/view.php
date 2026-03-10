<?php
require_once "../../config/db.php";
require_once "../../config/auth.php";
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: list.php");
    exit();
}

$title = "View Payment";
$cssPath = "../../public/assets/style.css";
include "../../includes/header.php";

$stmt = $conn->prepare("
    SELECT 
        p.*,
        u.name AS user_name,
        u.email,
        s.title AS submission_title,
        s.brand,
        s.model,
        s.year,
        s.price AS submission_price,
        s.status AS submission_status
    FROM payments p
    JOIN users u ON u.id = p.user_id
    JOIN car_submissions s ON s.id = p.submission_id
    WHERE p.id = ?
    LIMIT 1
");
$stmt->bind_param("i", $id);
$stmt->execute();
$payment = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$payment) {
    header("Location: list.php");
    exit();
}
?>

<div class="container" style="margin-top:16px;">
    <div class="card">
        <h2>Payment Details</h2>

        <div class="small"><b>Payment ID:</b> <?php echo (int)$payment['id']; ?></div>
        <div class="small"><b>User:</b> <?php echo htmlspecialchars($payment['user_name']); ?></div>
        <div class="small"><b>Email:</b> <?php echo htmlspecialchars($payment['email']); ?></div>
        <div class="small"><b>Submission:</b> <?php echo htmlspecialchars($payment['brand'] . " " . $payment['model']); ?></div>
        <div class="small"><b>Submission Status:</b> <?php echo htmlspecialchars($payment['submission_status']); ?></div>
        <div class="small"><b>Package:</b> <?php echo htmlspecialchars($payment['package_name']); ?></div>
        <div class="small"><b>Amount:</b> Rs <?php echo number_format((float)$payment['amount'], 2); ?></div>
        <div class="small"><b>Payment Method:</b> <?php echo htmlspecialchars($payment['payment_method']); ?></div>
        <div class="small"><b>Payment Status:</b> <?php echo htmlspecialchars($payment['status']); ?></div>
        <div class="small"><b>Created At:</b> <?php echo htmlspecialchars($payment['created_at']); ?></div>
        <div class="small"><b>Paid At:</b> <?php echo htmlspecialchars($payment['paid_at'] ?? 'Not paid yet'); ?></div>

        <div style="margin-top:16px; display:flex; gap:10px; flex-wrap:wrap;">
            <?php if ($payment['status'] === 'pending') { ?>
                <a class="btn primary" href="confirm.php?id=<?php echo (int)$payment['id']; ?>">Confirm Payment</a>
                <a class="btn danger" href="reject.php?id=<?php echo (int)$payment['id']; ?>" onclick="return confirm('Are you sure you want to reject this payment?');">Reject Payment</a>
            <?php } ?>

            <?php if ($payment['status'] === 'paid') { ?>
                <a class="btn primary" href="publish.php?submission_id=<?php echo (int)$payment['submission_id']; ?>">Publish Car</a>
            <?php } ?>

            <a class="btn light" href="list.php">Back</a>
        </div>
    </div>
</div>

<?php include "../../includes/footer.php"; ?>