<?php
// admin/candidates.php
session_start();
require_once '../includes/db.php';
requireAdminLogin();

$msg = '';
$error = '';

// Handle photo upload — returns filename on success, false on failure, null if no file sent
function handleCandidatePhotoUpload(&$error) {
    if (!isset($_FILES['photo']) || $_FILES['photo']['error'] === UPLOAD_ERR_NO_FILE) {
        return null; // no file chosen — that's fine, it's optional
    }
    if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
        $error = 'An error occurred while uploading the photo.';
        return false;
    }

    $allowed = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif'];
    $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
    $mime = mime_content_type($_FILES['photo']['tmp_name']);

    if (!isset($allowed[$ext]) || $mime !== $allowed[$ext]) {
        $error = 'Please upload a valid image file (jpg, png, or gif).';
        return false;
    }
    if ($_FILES['photo']['size'] > 3 * 1024 * 1024) { // 3MB max
        $error = 'The image must be smaller than 3MB.';
        return false;
    }

    $destDir = __DIR__ . '/../assets/img/';
    $filename = 'candidate_' . uniqid() . '.' . $ext;
    if (!move_uploaded_file($_FILES['photo']['tmp_name'], $destDir . $filename)) {
        $error = 'Could not save the uploaded photo.';
        return false;
    }
    return $filename;
}

// Add candidate
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_candidate'])) {
    $pos_id    = intval($_POST['position_id']);
    $full_name = clean($conn, $_POST['full_name'] ?? '');
    $manifesto = clean($conn, $_POST['manifesto'] ?? '');

    if (empty($full_name) || $pos_id === 0) {
        $error = 'Please fill in all fields.';
    } else {
        $photo = handleCandidatePhotoUpload($error);
        if ($photo === false) {
            // upload failed, $error already set
        } else {
            $photo = $photo ?: 'default.png';
            $stmt = $conn->prepare("INSERT INTO candidates (position_id, full_name, manifesto, photo) VALUES (?,?,?,?)");
            $stmt->bind_param("isss", $pos_id, $full_name, $manifesto, $photo);
            if ($stmt->execute()) $msg = 'The candidate has been added successfully.';
            else $error = 'An error occurred.';
        }
    }
}

// Update candidate photo only (from the table row)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_photo'])) {
    $cand_id = intval($_POST['candidate_id']);
    $photo = handleCandidatePhotoUpload($error);
    if ($photo === false) {
        // upload failed, $error already set
    } elseif ($photo === null) {
        $error = 'Please choose a photo to upload.';
    } else {
        $stmt = $conn->prepare("UPDATE candidates SET photo = ? WHERE id = ?");
        $stmt->bind_param("si", $photo, $cand_id);
        if ($stmt->execute()) $msg = 'The candidate photo has been updated.';
        else $error = 'An error occurred.';
    }
}

// Delete candidate
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM candidates WHERE id=$id");
    header("Location: candidates.php?msg=deleted");
    exit();
}

// Fetch
$positions = $conn->query("SELECT * FROM positions ORDER BY display_order")->fetch_all(MYSQLI_ASSOC);
$candidates = $conn->query("
    SELECT c.*, p.title as position_name 
    FROM candidates c 
    JOIN positions p ON c.position_id = p.id 
    ORDER BY p.display_order, c.full_name
")->fetch_all(MYSQLI_ASSOC);

if (isset($_GET['msg']) && $_GET['msg'] === 'deleted') $msg = 'The candidate has been deleted.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candidates — Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="admin-wrap">
    <div class="sidebar">
        <span class="brand">StudentVote<br><small style="font-size:.75rem;font-weight:400;color:rgba(255,255,255,.5);">Admin Panel</small></span>
        <a href="dashboard.php">Dashboard</a>
        <a href="candidates.php" class="active">Candidates</a>
        <a href="students.php">Students</a>
        <a href="results.php">Results</a>
        <a href="logout.php" style="color:#ff9999;">Log Out</a>
    </div>

    <div class="admin-main">
        <h2>Candidate Management</h2>

        <?php if ($msg):   ?><div class="alert-custom alert-success" style="margin-bottom:20px;"><?= $msg ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert-custom alert-danger"  style="margin-bottom:20px;"><?= $error ?></div><?php endif; ?>

        <!-- Add Form -->
        <div class="card-custom" style="margin-bottom:28px;">
            <h4 style="color:#1a3a6b;margin-bottom:16px;">Add New Candidate</h4>
            <form method="POST" enctype="multipart/form-data" style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                <div class="form-group" style="margin-bottom:0;">
                    <label>Candidate Name</label>
                    <input type="text" name="full_name" placeholder="Full name" required>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label>Position</label>
                    <select name="position_id" required style="width:100%;padding:10px 14px;border:1.5px solid #d0d8e8;border-radius:8px;font-size:.97rem;">
                        <option value="">-- Select Position --</option>
                        <?php foreach ($positions as $p): ?>
                        <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" style="grid-column:1/-1;margin-bottom:0;">
                    <label>Manifesto — Optional</label>
                    <input type="text" name="manifesto" placeholder="The candidate's platform or goals...">
                </div>
                <div class="form-group" style="grid-column:1/-1;margin-bottom:0;">
                    <label>Photo — Optional (jpg, png, or gif, max 3MB)</label>
                    <input type="file" name="photo" accept="image/jpeg,image/png,image/gif" style="width:100%;padding:8px 0;">
                </div>
                <div style="grid-column:1/-1;">
                    <button type="submit" name="add_candidate" class="btn-primary-custom">Add Candidate</button>
                </div>
            </form>
        </div>

        <!-- Candidates Table -->
        <h4 style="color:#1a3a6b;margin-bottom:14px;">Candidate List (<?= count($candidates) ?>)</h4>
        <table class="table-custom">
            <thead>
                <tr><th>#</th><th>Photo</th><th>Name</th><th>Position</th><th>Manifesto</th><th>Delete</th></tr>
            </thead>
            <tbody>
                <?php if (empty($candidates)): ?>
                <tr><td colspan="6" style="text-align:center;color:#999;">No candidates have been added yet.</td></tr>
                <?php else: ?>
                <?php foreach ($candidates as $i => $c): ?>
                <tr>
                    <td><?= $i+1 ?></td>
                    <td>
                        <img src="../assets/img/<?= htmlspecialchars($c['photo']) ?>"
                             onerror="this.src='../assets/img/default.png'"
                             alt="<?= htmlspecialchars($c['full_name']) ?>"
                             style="width:44px;height:44px;border-radius:50%;object-fit:cover;display:block;margin-bottom:6px;">
                        <form method="POST" enctype="multipart/form-data" style="display:flex;gap:4px;align-items:center;">
                            <input type="hidden" name="candidate_id" value="<?= $c['id'] ?>">
                            <input type="file" name="photo" accept="image/jpeg,image/png,image/gif" style="width:90px;font-size:.7rem;">
                            <button type="submit" name="update_photo" class="btn-primary-custom" style="padding:3px 8px;font-size:.7rem;">Set</button>
                        </form>
                    </td>
                    <td><strong><?= htmlspecialchars($c['full_name']) ?></strong></td>
                    <td><?= htmlspecialchars($c['position_name']) ?></td>
                    <td style="max-width:250px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($c['manifesto'] ?: '—') ?></td>
                    <td>
                        <a href="candidates.php?delete=<?= $c['id'] ?>" 
                           style="color:#dc3545;font-weight:600;text-decoration:none;"
                           onclick="return confirm('Are you sure you want to delete this candidate?')">
                            Delete
                        </a>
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
