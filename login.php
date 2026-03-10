<?php
require_once "../config/constants.php";
require_once "../config/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if ($email === '' || $pass === '') {
        $error = "Please enter email and password.";
    } else {

        $stmt = $conn->prepare("SELECT id, name, password_hash, role FROM users WHERE email=? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows === 1) {
            $u = $res->fetch_assoc();

            if (password_verify($pass, $u['password_hash'])) {
                $_SESSION['user_id']   = $u['id'];
                $_SESSION['user_name'] = $u['name'];
                $_SESSION['role']      = $u['role'];

                // Redirect by role
                if ($u['role'] === 'admin') {
                    header("Location: ../admin/dashboard.php");
                    exit();
                } else {
                    header("Location: ../user/dashboard.php");
                    exit();
                }

            } else {
                $error = "Wrong password.";
            }

        } else {
            $error = "Email not found.";
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php include "../includes/navbar.php"; ?>

<div class="container">
    <form class="card form" method="POST">
        <h2>Login</h2>

        <?php if ($error) echo "<div class='error'>" . htmlspecialchars($error) . "</div>"; ?>

        <div class="row">
            <label>Email</label>
            <input class="input" type="email" name="email" required>
        </div>

        <div class="row">
            <label>Password</label>
            <input class="input" type="password" name="password" required>
        </div>

        <button class="btn primary" type="submit" name="login">Login</button>

        <div style="margin-top:12px;">
            <a class="btn light" href="register.php">Create Account</a>
        </div>
    </form>
</div>

</body>
</html>