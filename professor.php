<?php
// 1. Start the session
session_start();

// 2. Is the user authenticated?
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header('Location: login.php');
    exit;
}

// 3 & 4. Authenticated but not a professor => deny access
if ($_SESSION['role'] !== 'prof') {
    // Send the user back to the page that matches their own role
    $pages = ['student' => 'student.php', 'admin' => 'admin.php'];
    $target = isset($pages[$_SESSION['role']]) ? $pages[$_SESSION['role']] : 'login.php';
    header('Location: ' . $target);
    exit;
}

// Authenticated professor: the page is displayed below
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Session Management - Professor</title>
</head>
<body>
    <h2>Session management</h2>
    <p>Welcome, Professor <?php echo htmlspecialchars($_SESSION['username']); ?>.</p>
    <!-- Session management content goes here -->
</body>
</html>