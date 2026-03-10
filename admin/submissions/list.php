<?php
require_once "../../config/db.php";
require_once "../../config/auth.php";
requireAdmin();

$title = "Car Submissions";
$cssPath = "../../public/assets/style.css";
include "../../includes/header.php";
include "../../includes/navbar.php";

$sql = "
SELECT s.*, u.name AS user_name
FROM car_submissions s
JOIN users u ON u.id = s.user_id
ORDER BY s.id DESC
";

$res = $conn->query($sql);
?>

<div class="container" style="margin-top:16px;">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
        <h2>Car Submissions</h2>
        <a class="btn light" href="../dashboard.php">Back</a>
    </div>

    <div class="grid">

        <?php if ($res && $res->num_rows > 0) { ?>
            <?php while ($row = $res->fetch_assoc()) { ?>

                <div class="card">

                    <div class="car-title">
                        <?php echo htmlspecialchars($row['brand'] . " " . $row['model']); ?>
                    </div>

                    <div class="small">
                        <b>User:</b> <?php echo htmlspecialchars($row['user_name']); ?>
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

                    <div class="small">
                        <b>Price:</b> Rs <?php echo number_format((float)$row['price'], 2); ?>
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
                        <?php } ?>
                    </div>

                    <?php if (!empty($row['admin_note'])) { ?>
                        <div class="small" style="margin-top:10px; color:#991b1b;">
                            <b>Admin Note:</b> <?php echo htmlspecialchars($row['admin_note']); ?>
                        </div>
                    <?php } ?>

                    <div style="margin-top:14px; display:flex; gap:8px; flex-wrap:wrap;">

                        <a class="btn light" href="view.php?id=<?php echo (int)$row['id']; ?>">
                            View
                        </a>

                        <?php if ($row['status'] === 'pending') { ?>
                            <a class="btn primary"
                               href="approve.php?id=<?php echo (int)$row['id']; ?>"
                               onclick="return confirm('Approve this submission for payment?');">
                                Approve for Payment
                            </a>

                            <a class="btn danger"
                               href="reject.php?id=<?php echo (int)$row['id']; ?>"
                               onclick="return confirm('Reject this submission?');">
                                Reject
                            </a>
                        <?php } ?>

                        <?php if ($row['status'] === 'approved_waiting_payment') { ?>
                            <button class="btn light" disabled>Waiting for User Payment</button>
                        <?php } ?>

                        <?php if ($row['status'] === 'payment_uploaded') { ?>
                            <a class="btn primary" href="../payments/list.php">
                                Verify Payment
                            </a>
                        <?php } ?>

                        <?php if ($row['status'] === 'published') { ?>
                            <button class="btn light" disabled>Published</button>
                        <?php } ?>

                        <?php if ($row['status'] === 'rejected') { ?>
                            <button class="btn light" disabled>Rejected</button>
                        <?php } ?>

                        <a class="btn danger"
                           href="delete.php?id=<?php echo (int)$row['id']; ?>"
                           onclick="return confirm('Are you sure you want to delete this submission?');">
                            Delete
                        </a>

                    </div>

                </div>

            <?php } ?>
        <?php } else { ?>
            <div class="card">No submissions found.</div>
        <?php } ?>

    </div>
</div>

<?php include "../../includes/footer.php"; ?>