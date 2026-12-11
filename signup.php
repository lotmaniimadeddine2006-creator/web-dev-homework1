<?php
$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1 & 2. Connect to the DBMS and select the attendance database
    $conn = new mysqli('localhost', 'root', '', 'attendance');
    if ($conn->connect_error) {
        die('Connection failed: ' . $conn->connect_error);
    }

    // 3. Extract form data
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email    = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm  = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
    $role     = isset($_POST['role']) ? $_POST['role'] : '';

    // 4. Validate
    if ($username === '' || $email === '' || $password === '' || $confirm === '' || $role === '') {
        $message = 'All fields are required.';
    } elseif (!in_array($role, ['student', 'prof', 'admin'], true)) {
        $message = 'Invalid role.';
    } elseif ($password !== $confirm) {
        $message = 'Password and confirmation password do not match.';
    } else {
        // 5. Check username availability
        $stmt = $conn->prepare('SELECT user_id FROM user_account WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = 'This username is already taken.';
        } else {
            // 6. Insert the new user with a hashed password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $conn->prepare('INSERT INTO user_account (username, password, email, role) VALUES (?, ?, ?, ?)');
            $ins->bind_param('ssss', $username, $hash, $email, $role);

            // 7. Display the result
            if ($ins->execute()) {
                $success = true;
                $message = 'Account created successfully. <a href="login.php">Log in</a>';
            } else {
                // e.g. duplicate email (UNIQUE constraint)
                $message = 'Error: could not create the account (the email may already be used).';
            }
            $ins->close();
        }
        $stmt->close();
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign up - Attendance Management System</title>
</head>
<body>
    <h2>Create an account</h2>

    <?php if ($message !== ''): ?>
        <p style="color:<?php echo $success ? 'green' : 'red'; ?>;"><?php echo $message; ?></p>
    <?php endif; ?>

    <form action="signup.php" method="POST">
        <label>Username:</label><br>
        <input type="text" name="username" maxlength="50" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" maxlength="255" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <label>Confirm password:</label><br>
        <input type="password" name="confirm_password" required><br><br>

        <label>Role:</label><br>
        <select name="role" required>
            <option value="student">Student</option>
            <option value="prof">Professor</option>
            <option value="admin">Administrator</option>
        </select><br><br>

        <input type="submit" value="Sign up">
    </form>
</body>
</html>