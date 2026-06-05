<?php
// admin/login.php
session_start();
require_once '../includes/db.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = clean($conn, $_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id']   = $admin['id'];
        $_SESSION['admin_user'] = $admin['username'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = 'Username or Password is incorrect.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — StudentVote</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#1a3a6b;">

<div class="form-box" style="margin-top:80px;">
    <div style="text-align:center;margin-bottom:20px;">
        <h2 style="margin-top:8px;">Admin Login</h2>
        <p class="subtitle">Voting System Administration</p>
    </div>

    <?php if ($error): ?><div class="alert-custom alert-danger"><?= $error ?></div><?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="admin" required autofocus>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn-primary-custom" style="width:100%;">
            Log In to Admin
        </button>
    </form>
    <p style="text-align:center;margin-top:16px;font-size:.85rem;color:#888;">
        Default: admin / password
    </p>
</div>

</body>
</html>
