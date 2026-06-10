<?php
// includes/db.php
// Database Connection

define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Change to your MySQL username
define('DB_PASS', '');            // Change to your MySQL password
define('DB_NAME', 'voting_system');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("
    <div style='text-align:center; margin-top:50px; font-family:Arial;'>
        <h2 style='color:red;'>Database Connection Failed</h2>
        <p>" . $conn->connect_error . "</p>
        <p>Make sure MySQL is running and that you have updated db.php.</p>
    </div>");
}
 
$conn->set_charset("utf8mb4");

// Helper: Sanitize input
function clean($conn, $data) {
    return mysqli_real_escape_string($conn, htmlspecialchars(trim($data)));
}

// Helper: Check if student is logged in
function requireStudentLogin() {
    if (!isset($_SESSION['student_id'])) {
        header("Location: ../index.php?msg=login_required");
        exit();
    }
}

// Helper: Check if admin is logged in
function requireAdminLogin() {
    if (!isset($_SESSION['admin_id'])) {
        header("Location: ../admin/login.php");
        exit();
    }
}

// Helper: Student ID must contain numbers (digits) only
function isValidStudentId($id) {
    return ctype_digit((string)$id);
}
?>
