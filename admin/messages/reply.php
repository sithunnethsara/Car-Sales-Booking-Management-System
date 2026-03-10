<?php
require_once "../../config/db.php";
require_once "../../config/auth.php";
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header("Location:list.php"); exit(); }

$title = "Reply Message";
$cssPath = "../../public/assets/style.css";
include "../../includes/header.php";
include "../../includes/navbar.php";

$ok=""; 
$err="";

/* Fetch message */
$stmt = $conn->prepare("
  SELECT m.*, u.name, u.email
  FROM messages m
  LEFT JOIN users u ON u.id = m.user_id
  WHERE m.id=? LIMIT 1
");
$stmt->bind_param("i", $id);
$stmt->execute();
$msg = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$msg) { header("Location:list.php"); exit(); }

/* Send reply */
if (isset($_POST['send_reply'])) {

  $reply = trim($_POST['admin_reply'] ?? '');

  if ($reply === '') {

    $err = "Please type a reply message.";

  } else {

    $u = $conn->prepare("
      UPDATE messages 
      SET admin_reply=?, status='replied', replied_at=NOW() 
      WHERE id=?
    ");

    $u->bind_param("si", $reply, $id);

    if ($u->execute()) {

      $ok = "Reply sent successfully.";

      /* clear textarea after sending */
      $msg['admin_reply'] = "";

      /* update status display */
      $msg['status'] = "replied";

    } else {

      $err = "Failed to save reply. Try again.";

    }

    $u->close();
  }
}
?>

<div class="container" style="margin-top:16px;">
  <div class="card form">

    <h2><?php echo htmlspecialchars($msg['subject']); ?></h2>

    <div class="small" style="margin:10px 0;">
      <b>From:</b> <?php echo htmlspecialchars($msg['name'] ?? 'Unknown'); ?>
      <?php if (!empty($msg['email'])) echo " (".htmlspecialchars($msg['email']).")"; ?>
      <br>
      <b>Status:</b> <?php echo htmlspecialchars($msg['status']); ?>
    </div>

    <div class="card" style="background:#f5f6fa; box-shadow:none; margin:10px 0;">
      <b>User Message:</b><br>
      <div class="small">
        <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
      </div>
    </div>

    <?php if($err): ?>
      <div class="error"><?php echo htmlspecialchars($err); ?></div>
    <?php endif; ?>

    <?php if($ok): ?>
      <div class="success"><?php echo htmlspecialchars($ok); ?></div>
    <?php endif; ?>

    <form method="POST">

      <label style="display:block;font-weight:800;margin-bottom:6px;">
        Admin Reply
      </label>

      <textarea 
        class="input"
        name="admin_reply"
        rows="5"
        placeholder="Type your reply..."
      ></textarea>

      <div style="margin-top:10px;">
        <button class="btn primary" name="send_reply" type="submit">
          Send Reply
        </button>

        <a class="btn light" href="list.php" style="margin-left:8px;">
          Back
        </a>
      </div>

    </form>

  </div>
</div>

<?php include "../../includes/footer.php"; ?>