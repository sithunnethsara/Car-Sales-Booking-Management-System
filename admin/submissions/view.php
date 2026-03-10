<?php
require_once "../../config/db.php";
require_once "../../config/auth.php";
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: list.php");
    exit();
}

$title = "View Submission";
$cssPath = "../../public/assets/style.css";
include "../../includes/header.php";
include "../../includes/navbar.php";

$stmt = $conn->prepare("
    SELECT s.*, u.name AS user_name, u.email
    FROM car_submissions s
    JOIN users u ON u.id = s.user_id
    WHERE s.id = ?
    LIMIT 1
");
$stmt->bind_param("i", $id);
$stmt->execute();
$submission = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$submission) {
    header("Location: list.php");
    exit();
}

$imgStmt = $conn->prepare("
    SELECT image_path
    FROM submission_images
    WHERE submission_id = ?
    ORDER BY id DESC
");
$imgStmt->bind_param("i", $id);
$imgStmt->execute();
$imgRes = $imgStmt->get_result();
?>

<div class="container" style="margin-top:16px;">
    <div class="card">
        <h2>Submission Details</h2>

        <div class="small"><b>User:</b> <?php echo htmlspecialchars($submission['user_name']); ?></div>
        <div class="small"><b>Email:</b> <?php echo htmlspecialchars($submission['email']); ?></div>
        <div class="small"><b>Title:</b> <?php echo htmlspecialchars($submission['title']); ?></div>
        <div class="small"><b>Brand:</b> <?php echo htmlspecialchars($submission['brand']); ?></div>
        <div class="small"><b>Model:</b> <?php echo htmlspecialchars($submission['model']); ?></div>
        <div class="small"><b>Year:</b> <?php echo htmlspecialchars($submission['year']); ?></div>
        <div class="small"><b>Price:</b> Rs <?php echo number_format((float)$submission['price'], 2); ?></div>
        <div class="small"><b>Location:</b> <?php echo htmlspecialchars($submission['location']); ?></div>
        <div class="small"><b>Mileage:</b> <?php echo htmlspecialchars($submission['mileage']); ?></div>
        <div class="small"><b>Condition:</b> <?php echo htmlspecialchars($submission['car_condition']); ?></div>
        <div class="small"><b>Status:</b> <?php echo htmlspecialchars($submission['status']); ?></div>

        <div class="small" style="margin-top:10px;">
            <b>Description:</b><br>
            <?php echo nl2br(htmlspecialchars($submission['description'] ?? '')); ?>
        </div>

        <div style="margin-top:16px; display:flex; gap:8px; flex-wrap:wrap;">
            <?php if ($submission['status'] === 'pending') { ?>
                <a class="btn primary" href="approve.php?id=<?php echo (int)$submission['id']; ?>">Approve</a>
                <a class="btn danger" href="reject.php?id=<?php echo (int)$submission['id']; ?>" onclick="return confirm('Are you sure you want to reject this submission?');">Reject</a>
            <?php } ?>

            <?php if ($submission['status'] === 'approved') { ?>
                <a class="btn primary" href="../payments/publish.php?submission_id=<?php echo (int)$submission['id']; ?>">Publish</a>
            <?php } ?>

            <?php if ($submission['status'] === 'published') { ?>
                <span class="btn light">Published</span>
            <?php } ?>

            <a class="btn light" href="list.php">Back</a>
        </div>
    </div>

    <h3 style="margin-top:20px;">Images</h3>
    <div class="grid">
        <?php while($img = $imgRes->fetch_assoc()) { ?>
            <div class="card">
                <img class="thumb" style="height:220px;" src="../../<?php echo htmlspecialchars($img['image_path']); ?>" alt="submission image">
            </div>
        <?php } ?>
    </div>
</div>

<?php
$imgStmt->close();
include "../../includes/footer.php";
?>