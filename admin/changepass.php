<?php
// change_password.php — isticmaal hal mar, dabadeed tirtir file-ka!
session_start();
require_once '../includes/db.php';

$msg = '';
$msgType = 'info';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = clean($conn, $_POST['username'] ?? '');
    $newpass  = $_POST['new_password'] ?? '';

    if ($username && $newpass) {
        $hash = password_hash($newpass, PASSWORD_DEFAULT);

        // Haddii username-ka horey u jiro -> update, haddii kale -> insert cusub
        $check = $conn->prepare("SELECT id FROM admins WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        $exists = $check->get_result()->fetch_assoc();

        if ($exists) {
            $stmt = $conn->prepare("UPDATE admins SET password = ? WHERE username = ?");
            $stmt->bind_param("ss", $hash, $username);
            $stmt->execute();
            $msg = "Password-ka '$username' waa la beddelay!";
            $msgType = 'success';
        } else {
            $stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $username, $hash);
            $stmt->execute();
            $msg = "Admin cusub '$username' waa la abuuray!";
            $msgType = 'success';
        }
    } else {
        $msg = "Fadlan buuxi labada goobood.";
        $msgType = 'danger';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beddel Admin Password — StudentVote</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#1a3a6b;">

<div class="form-box" style="margin-top:80px;">
    <div style="text-align:center;margin-bottom:20px;">
        <h2 style="margin-top:8px;">Beddel Admin</h2>
        <p class="subtitle">Voting System Administration</p>
    </div>

    <?php if ($msg): ?>
        <div class="alert-custom alert-<?= $msgType ?>"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="admin" value="admin" required>
        </div>
        <div class="form-group">
            <label>Password Cusub</label>
            <input type="text" name="new_password" placeholder="Geli password cusub" required>
        </div>
        <button type="submit" class="btn-primary-custom" style="width:100%;">
            Kaydi Password
        </button>
    </form>
    <p style="text-align:center;margin-top:16px;font-size:.85rem;color:#888;">
        Marka aad dhamayso, tirtir file-kan!
    </p>
</div>

</body>
</html>
