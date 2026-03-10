<?php
require_once "../../config/db.php";
require_once "../../config/auth.php";
requireAdmin();

$title = "Payments";
$cssPath = "../../public/assets/style.css";
include "../../includes/header.php";
include "../../includes/navbar.php";

$sql = "
SELECT p.*, u.name, s.brand, s.model, s.title
FROM payments p
JOIN users u ON u.id = p.user_id
JOIN car_submissions s ON s.id = p.submission_id
ORDER BY p.id DESC
";

$res = $conn->query($sql);
?>

<div class="container" style="margin-top:16px;">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
        <h2>Payment Requests</h2>
        <a class="btn light" href="../dashboard.php">Back</a>
    </div>

    <div class="grid">
        <?php if($res && $res->num_rows > 0){ ?>
            <?php while($row = $res->fetch_assoc()) { ?>
                <div class="card">
                    <div class="car-title">
                        <?php echo htmlspecialchars($row['brand'] . " " . $row['model']); ?>
                    </div>

                    <div class="small"><b>User:</b> <?php echo htmlspecialchars($row['name']); ?></div>
                    <div class="small"><b>Submission:</b> <?php echo htmlspecialchars($row['title']); ?></div>
                    <div class="small"><b>Amount:</b> Rs <?php echo number_format((float)$row['amount'], 2); ?></div>

                    <div class="small">
                        <b>Status:</b>
                        <?php if($row['status'] === 'pending'){ ?>
                            <span class="badge booked">Pending</span>
                        <?php } elseif($row['status'] === 'paid'){ ?>
                            <span class="badge available">Paid</span>
                        <?php } elseif($row['status'] === 'failed'){ ?>
                            <span class="badge sold">Rejected</span>
                        <?php } ?>
                    </div>

                    <?php if (!empty($row['slip_image'])) { ?>
                        <div style="margin-top:12px;">
                            <a href="../../<?php echo htmlspecialchars($row['slip_image']); ?>" target="_blank">
                                <img
                                    src="../../<?php echo htmlspecialchars($row['slip_image']); ?>"
                                    alt="Payment Slip"
                                    style="width:100%; max-height:220px; object-fit:cover; border-radius:10px; border:1px solid #ddd;"
                                >
                            </a>
                        </div>
                    <?php } else { ?>
                        <div class="small" style="margin-top:10px; color:#991b1b;">
                            <b>No slip uploaded</b>
                        </div>
                    <?php } ?>

                    <div style="margin-top:14px; display:flex; gap:8px; flex-wrap:wrap;">

                        <?php if($row['status'] === 'pending' && !empty($row['slip_image'])){ ?>
                            <a class="btn primary"
                               href="confirm.php?id=<?php echo (int)$row['id']; ?>"
                               onclick="return confirm('Confirm this payment?');">
                                Confirm Payment
                            </a>

                            <a class="btn danger"
                               href="reject.php?id=<?php echo (int)$row['id']; ?>"
                               onclick="return confirm('Reject this payment?');">
                                Reject
                            </a>

                        <?php } elseif($row['status'] === 'paid' && !empty($row['slip_image'])){ ?>
                            <a class="btn primary"
                               href="publish.php?submission_id=<?php echo (int)$row['submission_id']; ?>"
                               onclick="return confirm('Publish this car now?');">
                                Publish Car
                            </a>

                        <?php } elseif(empty($row['slip_image'])){ ?>
                            <button class="btn light" disabled>No Slip Uploaded</button>
                        <?php } ?>

                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="card">No payment requests found.</div>
        <?php } ?>
    </div>
</div>

<?php include "../../includes/footer.php"; ?>