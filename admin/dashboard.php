<?php
// admin/dashboard.php
session_start();
require_once '../includes/db.php';
requireAdminLogin();

// Stats
$total_students = $conn->query("SELECT COUNT(*) as c FROM students")->fetch_assoc()['c'];
$voted_count    = $conn->query("SELECT COUNT(*) as c FROM students WHERE has_voted=1")->fetch_assoc()['c'];
$total_candidates = $conn->query("SELECT COUNT(*) as c FROM candidates")->fetch_assoc()['c'];
$total_votes    = $conn->query("SELECT COUNT(*) as c FROM votes")->fetch_assoc()['c'];
$turnout = $total_students > 0 ? round(($voted_count / $total_students) * 100) : 0;

// Toggle voting open/close
if (isset($_GET['toggle'])) {
    $current = $conn->query("SELECT setting_value FROM settings WHERE setting_key='voting_open'")->fetch_assoc()['setting_value'];
    $new_val = $current === '1' ? '0' : '1';
    $conn->query("UPDATE settings SET setting_value='$new_val' WHERE setting_key='voting_open'");
    header("Location: dashboard.php?msg=toggled");
    exit();
}

// Reset all votes
if (isset($_GET['reset']) && $_GET['reset'] === 'confirm') {
    $conn->query("DELETE FROM votes");
    $conn->query("UPDATE students SET has_voted=0");
    header("Location: dashboard.php?msg=reset");
    exit();
}

$voting_open = $conn->query("SELECT setting_value FROM settings WHERE setting_key='voting_open'")->fetch_assoc()['setting_value'];

// Recent votes
$recent = $conn->query("
    SELECT s.full_name, s.student_id, v.voted_at, p.title as position
    FROM votes v
    JOIN students s ON v.student_id = s.id
    JOIN positions p ON v.position_id = p.id
    ORDER BY v.voted_at DESC
    LIMIT 10
")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — StudentVote</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="admin-wrap">
    <!-- Sidebar -->
    <div class="sidebar">
        <span class="brand">StudentVote<br><small style="font-size:.75rem;font-weight:400;color:rgba(255,255,255,.5);">Admin Panel</small></span>
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="candidates.php">Candidates</a>
        <a href="students.php">Students</a>
        <a href="results.php">Results</a>
        <a href="../results.php" target="_blank">View Public Page</a>
        <a href="logout.php" style="margin-top:auto;color:#ff9999;">Log Out</a>
    </div>

    <!-- Main Content -->
    <div class="admin-main">
        <h2>Dashboard</h2>

        <?php if (isset($_GET['msg'])): ?>
        <div class="alert-custom alert-success" style="margin-bottom:20px;">
            <?= $_GET['msg'] === 'toggled' ? 'The voting status has been changed.' : 'All votes have been deleted.' ?>
        </div>
        <?php endif; ?>

        <!-- Stats Grid -->
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:28px;">
            <div class="stat-card">
                <div class="number"><?= $total_students ?></div>
                <div class="label">Students</div>
            </div>
            <div class="stat-card">
                <div class="number"><?= $voted_count ?></div>
                <div class="label">Voted</div>
            </div>
            <div class="stat-card">
                <div class="number"><?= $total_candidates ?></div>
                <div class="label">Candidates</div>
            </div>
            <div class="stat-card">
                <div class="number"><?= $turnout ?>%</div>
                <div class="label">Turnout</div>
            </div>
        </div>

        <!-- Controls -->
        <div class="card-custom" style="margin-bottom:24px;">
            <h4 style="color:#1a3a6b;margin-bottom:16px;">Election Controls</h4>
            <div style="display:flex;gap:14px;flex-wrap:wrap;align-items:center;">
                <div>
                    <strong>Current Status:</strong>
                    <?php if ($voting_open === '1'): ?>
                        <span style="color:#198754;font-weight:700;">OPEN</span>
                    <?php else: ?>
                        <span style="color:#dc3545;font-weight:700;">CLOSED</span>
                    <?php endif; ?>
                </div>
                <a href="dashboard.php?toggle=1" class="btn-primary-custom" 
                   onclick="return confirm('Are you sure you want to change the voting status?')"
                   style="padding:9px 20px;font-size:.9rem;">
                    <?= $voting_open === '1' ? 'Close Voting' : 'Open Voting' ?>
                </a>
                <a href="dashboard.php?reset=confirm" class="btn-primary-custom"
                   style="background:#dc3545;padding:9px 20px;font-size:.9rem;"
                   onclick="return confirm('WARNING: All votes will be deleted. Are you sure?')">
                    Reset
                </a>
                <a href="results.php" class="btn-accent" style="padding:9px 20px;font-size:.9rem;">
                    View Results
                </a>
            </div>
        </div>

        <!-- Recent Votes -->
        <h4 style="color:#1a3a6b;margin-bottom:14px;">Recent Votes</h4>
        <?php if (empty($recent)): ?>
            <div class="alert-custom alert-info">No votes have been cast yet.</div>
        <?php else: ?>
        <table class="table-custom">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Student ID</th>
                    <th>Position</th>
                    <th>Time</th>
                    
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recent as $r): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($r['full_name']) ?></strong></td>
                    <td><?= htmlspecialchars($r['student_id']) ?></td>
                    <td><?= htmlspecialchars($r['position']) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($r['voted_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
