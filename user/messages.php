<?php
require_once "../config/db.php";
require_once "../config/auth.php";
requireUser();

$title = "Message Admin";
$cssPath = "../public/assets/style.css";
include "../includes/header.php";
include "../includes/navbar.php";

$userId = currentUserId();
$ok = "";
$err = "";

if(isset($_POST['send'])){
  $subject = trim($_POST['subject'] ?? '');
  $message = trim($_POST['message'] ?? '');

  if($subject=='' || $message==''){
    $err = "Please fill subject and message.";
  } else {
    $stmt = $conn->prepare("INSERT INTO messages(user_id,subject,message,status) VALUES(?,?,?,'new')");
    $stmt->bind_param("iss", $userId, $subject, $message);

    if($stmt->execute()){
      $ok = "Message sent to admin.";
    } else {
      $err = "Failed. Try again.";
    }
    $stmt->close();
  }
}

/* ✅ Fetch user messages + admin reply */
$stmt = $conn->prepare("
  SELECT id, subject, message, status, created_at, admin_reply, replied_at
  FROM messages
  WHERE user_id=?
  ORDER BY id DESC
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$all = $stmt->get_result();
$stmt->close();
?>

<div class="container" style="margin-top:16px;">

  <div class="card form">
    <h2>Contact Admin</h2>

    <?php if($err) echo "<div class='error'>".htmlspecialchars($err)."</div>"; ?>
    <?php if($ok)  echo "<div class='success'>".htmlspecialchars($ok)."</div>"; ?>

    <form method="POST">
      <div class="row">
        <label>Subject</label>
        <input class="input" name="subject" required>
      </div>

      <div class="row">
        <label>Message</label>
        <textarea class="input" name="message" rows="6" required></textarea>
      </div>

      <button class="btn primary" name="send">Send</button>
    </form>
  </div>

  <h3 style="margin:18px 0 10px;">My Messages</h3>

  <?php if($all && $all->num_rows > 0): ?>
    <?php while($m = $all->fetch_assoc()): ?>
      <div class="review-card">
        <p class="review-top">
          <strong><?php echo htmlspecialchars($m['subject']); ?></strong>

          <span class="badge <?php echo ($m['status']==='replied'?'available':'booked'); ?>">
            <?php echo htmlspecialchars($m['status']); ?>
          </span>
        </p>

        <p class="small">
          <?php if(!empty($m['created_at'])): ?>
            <b>Sent:</b> <?php echo htmlspecialchars($m['created_at']); ?>
          <?php endif; ?>
        </p>

        <p class="review-text"><?php echo nl2br(htmlspecialchars($m['message'])); ?></p>

        <?php if(!empty($m['admin_reply'])): ?>
          <p class="review-reply">
            <b>Admin Reply:</b><br>
            <?php echo nl2br(htmlspecialchars($m['admin_reply'])); ?>
            <?php if(!empty($m['replied_at'])): ?>
              <div class="small" style="margin-top:6px;">
                <b>Replied:</b> <?php echo htmlspecialchars($m['replied_at']); ?>
              </div>
            <?php endif; ?>
          </p>
        <?php else: ?>
          <p class="small" style="margin-top:10px;">No reply yet.</p>
        <?php endif; ?>

      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p>No messages yet.</p>
  <?php endif; ?>

</div>

<?php include "../includes/footer.php"; ?>