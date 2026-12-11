<?php
session_start();

// Only authenticated administrators may see this page
if (!isset($_SESSION['user_id'], $_SESSION['role'])) {
    header('Location: login.php');
    exit;
}
if ($_SESSION['role'] !== 'admin') {
    $pages = ['student' => 'student.php', 'prof' => 'professor.php'];
    header('Location: ' . (isset($pages[$_SESSION['role']]) ? $pages[$_SESSION['role']] : 'login.php'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Administrator space</title>
</head>
<body>
    <h2>Administrator space</h2>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (administrator).</p>
    <p><a href="logout.php">Log out</a></p>
</body>
</html>