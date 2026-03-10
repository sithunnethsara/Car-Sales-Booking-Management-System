<?php
require_once "../config/db.php";
require_once "../config/auth.php";
requireUser();

$title = "My Submissions";
$cssPath = "../public/assets/style.css";
include "../includes/header.php";
include "../includes/navbar.php";

$userId = currentUserId();

$stmt = $conn->prepare("
    SELECT *
    FROM car_submissions
    WHERE user_id=?
    ORDER BY id DESC
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$res = $stmt->get_result();
?>

<div class="container" style="margin-top:16px;">

    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
        <h2>My Car Submissions</h2>
        <a class="btn light" href="dashboard.php">Back</a>
    </div>

    <div class="grid">

        <?php if($res && $res->num_rows > 0){ ?>
            <?php while($row = $res->fetch_assoc()) { ?>

                <div class="card">

                    <div class="car-title">
                        <?php echo htmlspecialchars($row['brand'] . " " . $row['model']); ?>
                    </div>

                    <div class="small">
                        <b>Title:</b> <?php echo htmlspecialchars($row['title']); ?>
                    </div>

                    <div class="small">
                        <b>Year:</b> <?php echo (int)$row['year']; ?>
                    </div>

                    <div class="small">
                        <b>Location:</b> <?php echo htmlspecialchars($row['location']); ?>
                    </div>

                    <div class="price">
                        Rs <?php echo number_format((float)$row['price'], 2); ?>
                    </div>

                    <div style="margin-top:10px;">

                        <?php if ($row['status'] === 'pending') { ?>
                            <span class="badge booked">Pending Review</span>

                        <?php } elseif ($row['status'] === 'approved_waiting_payment') { ?>
                            <span class="badge available">Approved - Waiting for Payment</span>

                        <?php } elseif ($row['status'] === 'payment_uploaded') { ?>
                            <span class="badge booked">Payment Submitted</span>

                        <?php } elseif ($row['status'] === 'published') { ?>
                            <span class="badge available">Published</span>

                        <?php } elseif ($row['status'] === 'rejected') { ?>
                            <span class="badge sold">Rejected</span>

                        <?php } else { ?>
                            <span class="badge booked"><?php echo htmlspecialchars($row['status']); ?></span>
                        <?php } ?>

                    </div>

                    <?php if (!empty($row['admin_note'])) { ?>
                        <div class="small" style="margin-top:10px; color:#991b1b;">
                            <b>Admin Note:</b>
                            <?php echo htmlspecialchars($row['admin_note']); ?>
                        </div>
                    <?php } ?>

                    <div style="margin-top:14px; display:flex; gap:8px; flex-wrap:wrap;">

                        <a class="btn light"
                           href="view-submission.php?id=<?php echo (int)$row['id']; ?>">
                            View
                        </a>

                        <?php if ($row['status'] === 'approved_waiting_payment') { ?>

                            <a class="btn primary"
                               href="payment.php?submission_id=<?php echo (int)$row['id']; ?>">
                                Pay Now
                            </a>

                        <?php } elseif ($row['status'] === 'payment_uploaded') { ?>

                            <button class="btn light" disabled>
                                Waiting for Admin Verification
                            </button>

                        <?php } elseif ($row['status'] === 'published') { ?>

                            <button class="btn light" disabled>
                                Live Now
                            </button>

                        <?php } elseif ($row['status'] === 'rejected') { ?>

                            <button class="btn danger" disabled>
                                Rejected
                            </button>

                        <?php } else { ?>

                            <button class="btn light" disabled>
                                Waiting
                            </button>

                        <?php } ?>

                    </div>

                </div>

            <?php } ?>
        <?php } else { ?>

            <div class="card">
                No submissions found.
            </div>

        <?php } ?>

    </div>
</div>

<?php
$stmt->close();
include "../includes/footer.php";
?>