
<?php
session_start();
// If already logged in, no need to show the form again
if (isset($_SESSION['user_id'], $_SESSION['role'])) {
    $pages = ['student' => 'student.php', 'prof' => 'professor.php', 'admin' => 'admin.php'];
    if (isset($pages[$_SESSION['role']])) {
        header('Location: ' . $pages[$_SESSION['role']]);
        exit;
    }
}
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Attendance Management System</title>
</head>
<body>
    <h2>Login</h2>

    <?php if ($error === 'invalid'): ?>
        <p style="color:red;">Incorrect username or password.</p>
    <?php elseif ($error === 'empty'): ?>
        <p style="color:red;">Please fill in all fields.</p>
    <?php endif; ?>

    <form action="check_login.php" method="POST">
        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username" required><br><br>

        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" required><br><br>

        <input type="submit" value="Login">
    </form>
</body>
</html>