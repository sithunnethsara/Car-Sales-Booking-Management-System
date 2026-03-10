<?php
require_once "../config/db.php";
require_once "../config/auth.php";
requireUser();

$title = "Rate Website";
$cssPath = "../public/assets/style.css";
include "../includes/header.php";
include "../includes/navbar.php";

$userId = currentUserId();
$ok = "";
$err = "";

/*
Table assumption:
ratings: id, user_id, stars, comment, admin_reply, created_at
users: id, name
*/

if (isset($_POST['rate'])) {

  $stars = (int)($_POST['rating'] ?? 0);
  $comment = trim($_POST['message'] ?? '');

  if ($comment === '') {
    $err = "Please write your feedback message.";
  } elseif ($stars < 1 || $stars > 5) {
    $err = "Please select rating (1 to 5).";
  } else {
    $stmt = $conn->prepare("INSERT INTO ratings (user_id, stars, comment) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $userId, $stars, $comment);

    if ($stmt->execute()) {
      $ok = "Thanks for your rating!";
    } else {
      $err = "Failed. Try again.";
    }
    $stmt->close();
  }
}

/* Fetch all reviews */
$sql = "
  SELECT r.id, r.stars, r.comment, r.admin_reply, r.created_at, u.name
  FROM ratings r
  JOIN users u ON u.id = r.user_id
  ORDER BY r.id DESC
";
$all = $conn->query($sql);
?>

<div class="container feedback-wrap" style="margin-top:16px;">

  <h2>Leave Feedback</h2>

  <?php if ($err) { ?>
    <div class="error"><?php echo htmlspecialchars($err); ?></div>
  <?php } ?>

  <?php if ($ok) { ?>
    <div class="success"><?php echo htmlspecialchars($ok); ?></div>
  <?php } ?>

  <form method="POST" class="feedback-form">
    <textarea name="message" class="input" rows="4" placeholder="Write your feedback..." required></textarea>

    <select name="rating" class="input" required>
      <option value="" disabled selected>Select rating</option>
      <option value="5">⭐⭐⭐⭐⭐</option>
      <option value="4">⭐⭐⭐⭐</option>
      <option value="3">⭐⭐⭐</option>
      <option value="2">⭐⭐</option>
      <option value="1">⭐</option>
    </select>

    <button class="btn primary" name="rate" type="submit">Submit</button>
  </form>

  <h3 style="margin-top:18px;">All Reviews</h3>

  <?php if ($all && $all->num_rows > 0) { ?>
    <?php while($f = $all->fetch_assoc()): ?>
      <div class="review-card">
        <p class="review-top">
          <strong><?php echo htmlspecialchars($f['name']); ?></strong>
          <span class="review-stars"><?php echo str_repeat("⭐", (int)$f['stars']); ?></span>
        </p>

        <p class="review-text"><?php echo nl2br(htmlspecialchars($f['comment'])); ?></p>

        <?php if (!empty($f['admin_reply'])): ?>
          <p class="review-reply">
            <b>Admin:</b> <?php echo nl2br(htmlspecialchars($f['admin_reply'])); ?>
          </p>
        <?php endif; ?>
      </div>
    <?php endwhile; ?>
  <?php } else { ?>
    <p>No reviews yet.</p>
  <?php } ?>

</div>

<?php include "../includes/footer.php"; ?>