<?php
// admin/results.php
session_start();
require_once '../includes/db.php';
requireAdminLogin();

$total_students = $conn->query("SELECT COUNT(*) as c FROM students")->fetch_assoc()['c'];
$voted_count    = $conn->query("SELECT COUNT(*) as c FROM students WHERE has_voted=1")->fetch_assoc()['c'];
$turnout = $total_students > 0 ? round(($voted_count / $total_students) * 100) : 0;

$positions_res = $conn->query("SELECT * FROM positions ORDER BY display_order ASC");
$positions_data = [];
while ($pos = $positions_res->fetch_assoc()) {
    $total_votes_pos = $conn->query("SELECT COUNT(*) as c FROM votes WHERE position_id={$pos['id']}")->fetch_assoc()['c'];
    $cand_res = $conn->query("
        SELECT c.full_name, COUNT(v.id) as vote_count
        FROM candidates c
        LEFT JOIN votes v ON c.id = v.candidate_id
        WHERE c.position_id = {$pos['id']}
        GROUP BY c.id ORDER BY vote_count DESC
    ");
    $pos['candidates'] = $cand_res->fetch_all(MYSQLI_ASSOC);
    $pos['total_votes'] = $total_votes_pos;
    $positions_data[] = $pos;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Results — Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="admin-wrap">
    <div class="sidebar">
        <span class="brand">StudentVote<br><small style="font-size:.75rem;font-weight:400;color:rgba(255,255,255,.5);">Admin Panel</small></span>
        <a href="dashboard.php">Dashboard</a>
        <a href="candidates.php">Candidates</a>
        <a href="students.php">Students</a>
        <a href="results.php" class="active">Results</a>
        <a href="logout.php" style="color:#ff9999;">Log Out</a>
    </div>

    <div class="admin-main">
        <h2>Election Results</h2>

        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:28px;">
            <div class="stat-card"><div class="number"><?= $total_students ?></div><div class="label">Students</div></div>
            <div class="stat-card"><div class="number"><?= $voted_count ?></div><div class="label">Voted</div></div>
            <div class="stat-card"><div class="number"><?= $turnout ?>%</div><div class="label">Turnout</div></div>
        </div>

        <?php foreach ($positions_data as $pos): ?>
        <div class="card-custom" style="margin-bottom:20px;">
            <div class="position-header" style="margin-bottom:16px;">
                <?= htmlspecialchars($pos['title']) ?>
                <span style="float:right;font-size:.85rem;font-weight:500;color:rgba(240,192,48,.8);"><?= $pos['total_votes'] ?> votes</span>
            </div>
            <?php
            $max = !empty($pos['candidates']) ? $pos['candidates'][0]['vote_count'] : 0;
            foreach ($pos['candidates'] as $i => $cand):
                $pct = $pos['total_votes'] > 0 ? round(($cand['vote_count'] / $pos['total_votes']) * 100) : 0;
                $winner = ($i === 0 && $cand['vote_count'] > 0);
            ?>
            <div class="result-bar-wrap">
                <div class="result-bar-label">
                    <span><strong><?= htmlspecialchars($cand['full_name']) ?></strong></span>
                    <span style="font-weight:700;color:#1a3a6b;"><?= $cand['vote_count'] ?> (<?= $pct ?>%)</span>
                </div>
                <div class="result-bar">
                    <div class="result-bar-fill <?= $winner ? 'winner' : '' ?>" style="width:<?= $pct ?>%"></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>
