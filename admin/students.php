<?php
// admin/students.php
session_start();
require_once '../includes/db.php';
requireAdminLogin();

$msg = '';
$error = '';

// Delete student
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM votes WHERE student_id=$id");
    $conn->query("DELETE FROM students WHERE id=$id");
    header("Location: students.php?msg=deleted");
    exit();
}

// Reset student vote
if (isset($_GET['reset_vote'])) {
    $id = intval($_GET['reset_vote']);
    $conn->query("DELETE FROM votes WHERE student_id=$id");
    $conn->query("UPDATE students SET has_voted=0 WHERE id=$id");
    header("Location: students.php?msg=reset");
    exit();
}

$students = $conn->query("SELECT * FROM students ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'deleted') $msg = 'The student has been deleted.';
    if ($_GET['msg'] === 'reset')   $msg = 'The student\'s vote has been reset.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students — Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="admin-wrap">
    <div class="sidebar">
        <span class="brand">StudentVote<br><small style="font-size:.75rem;font-weight:400;color:rgba(255,255,255,.5);">Admin Panel</small></span>
        <a href="dashboard.php">Dashboard</a>
        <a href="candidates.php">Candidates</a>
        <a href="students.php" class="active">Students</a>
        <a href="results.php">Results</a>
        <a href="logout.php" style="color:#ff9999;">Log Out</a>
    </div>

    <div class="admin-main">
        <h2>Student Management</h2>

        <?php if ($msg): ?><div class="alert-custom alert-success" style="margin-bottom:20px;"><?= $msg ?></div><?php endif; ?>

        <p style="color:#666;margin-bottom:18px;">Total Students: <strong><?= count($students) ?></strong></p>

        <table class="table-custom">
            <thead>
                <tr><th>#</th><th>Name</th><th>Student ID</th><th>Email</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php if (empty($students)): ?>
                <tr><td colspan="6" style="text-align:center;color:#999;">No students have registered yet.</td></tr>
                <?php else: ?>
                <?php foreach ($students as $i => $s): ?>
                <tr>
                    <td><?= $i+1 ?></td>
                    <td><strong><?= htmlspecialchars($s['full_name']) ?></strong></td>
                    <td><?= htmlspecialchars($s['student_id']) ?></td>
                    <td><?= htmlspecialchars($s['email']) ?></td>
                    <td>
                        <?php if ($s['has_voted']): ?>
                            <span class="badge-voted">Voted</span>
                        <?php else: ?>
                            <span class="badge-pending">Not voted</span>
                        <?php endif; ?>
                    </td>
                    <td style="display:flex;gap:8px;">
                        <?php if ($s['has_voted']): ?>
                        <a href="students.php?reset_vote=<?= $s['id'] ?>"
                           style="color:#f0c030;font-weight:600;text-decoration:none;font-size:.85rem;"
                           onclick="return confirm('Reset this student\'s vote?')">Reset</a>
                        <?php endif; ?>
                        <a href="students.php?delete=<?= $s['id'] ?>"
                           style="color:#dc3545;font-weight:600;text-decoration:none;font-size:.85rem;"
                           onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
