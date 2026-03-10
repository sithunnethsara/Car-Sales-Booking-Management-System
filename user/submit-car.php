<?php
require_once "../config/db.php";
require_once "../config/constants.php";
require_once "../config/auth.php";
requireUser();

$title = "Sell My Car";
$cssPath = "../public/assets/style.css";
include "../includes/header.php";
include "../includes/navbar.php";

$userId = currentUserId();
$ok = "";
$err = "";

if (isset($_POST['submit'])) {
    $titleCar = trim($_POST['title'] ?? '');
    $brand = trim($_POST['brand'] ?? '');
    $model = trim($_POST['model'] ?? '');
    $year = (int)($_POST['year'] ?? 0);
    $price = (float)($_POST['price'] ?? 0);
    $location = trim($_POST['location'] ?? '');
    $mileage = (int)($_POST['mileage'] ?? 0);
    $cond = trim($_POST['car_condition'] ?? 'used');
    $desc = trim($_POST['description'] ?? '');

    if ($titleCar === '' || $brand === '' || $model === '' || $year <= 0 || $price <= 0 || $location === '') {
        $err = "Please fill all required fields.";
    } else {
        $stmt = $conn->prepare("
            INSERT INTO car_submissions
            (user_id, title, brand, model, year, price, location, mileage, car_condition, description, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
        ");
        $stmt->bind_param(
            "isssidsiss",
            $userId,
            $titleCar,
            $brand,
            $model,
            $year,
            $price,
            $location,
            $mileage,
            $cond,
            $desc
        );

        if ($stmt->execute()) {
            $submissionId = $stmt->insert_id;
            $stmt->close();

            if (!is_dir(UPLOAD_SUBMISSION_PATH)) {
                mkdir(UPLOAD_SUBMISSION_PATH, 0777, true);
            }

            if (isset($_FILES['images']) && is_array($_FILES['images']['name'])) {
                for ($i = 0; $i < count($_FILES['images']['name']); $i++) {
                    if ($_FILES['images']['error'][$i] === 0) {
                        $tmp = $_FILES['images']['tmp_name'][$i];
                        $ext = pathinfo($_FILES['images']['name'][$i], PATHINFO_EXTENSION);
                        $newName = "sub_" . $submissionId . "_" . time() . "_" . $i . "." . $ext;
                        $destAbs = UPLOAD_SUBMISSION_PATH . $newName;

                        if (move_uploaded_file($tmp, $destAbs)) {
                            $relPath = "uploads/submissions/" . $newName;

                            $imgStmt = $conn->prepare("
                                INSERT INTO submission_images (submission_id, image_path)
                                VALUES (?, ?)
                            ");
                            $imgStmt->bind_param("is", $submissionId, $relPath);
                            $imgStmt->execute();
                            $imgStmt->close();
                        }
                    }
                }
            }

            $ok = "Your car submission was sent successfully. Admin will review it.";
        } else {
            $err = "Submission failed. Please try again.";
            $stmt->close();
        }
    }
}
?>

<div class="container" style="margin-top:16px;">
    <div class="card form">
        <h2>Submit Your Car</h2>

        <?php if ($err) echo "<div class='error'>" . htmlspecialchars($err) . "</div>"; ?>
        <?php if ($ok) echo "<div class='success'>" . htmlspecialchars($ok) . "</div>"; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="row">
                <label>Title *</label>
                <input class="input" name="title" required>
            </div>

            <div class="row">
                <label>Brand *</label>
                <input class="input" name="brand" required>
            </div>

            <div class="row">
                <label>Model *</label>
                <input class="input" name="model" required>
            </div>

            <div class="row">
                <label>Year *</label>
                <input class="input" type="number" name="year" required>
            </div>

            <div class="row">
                <label>Price (LKR) *</label>
                <input class="input" type="number" step="0.01" name="price" required>
            </div>

            <div class="row">
                <label>Location *</label>
                <input class="input" name="location" required>
            </div>

            <div class="row">
                <label>Mileage</label>
                <input class="input" type="number" name="mileage">
            </div>

            <div class="row">
                <label>Condition</label>
                <select name="car_condition">
                    <option value="used">Used</option>
                    <option value="brand_new">Brand New</option>
                    <option value="modified">Modified</option>
                </select>
            </div>

            <div class="row">
                <label>Description</label>
                <textarea class="input" name="description" rows="5"></textarea>
            </div>

            <div class="row">
                <label>Images</label>
                <input class="input" type="file" name="images[]" multiple>
            </div>

            <button class="btn primary" type="submit" name="submit">Submit Car</button>
        </form>
    </div>
</div>

<?php include "../includes/footer.php"; ?>