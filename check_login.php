
<?php
session_start();

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

// 1. Connect to the attendance database
$conn = new mysqli('localhost', 'root', '', 'attendance');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// 2. Extract the submitted data
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($username === '' || $password === '') {
    header('Location: login.php?error=empty');
    exit;
}

// 3. Search for the user (prepared statement => protects against SQL injection)
$stmt = $conn->prepare('SELECT user_id, username, password, role FROM user_account WHERE username = ?');
$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
$conn->close();

// 4. Verify the password against the stored hash
if ($user && password_verify($password, $user['password'])) {

    // 5. Credentials are correct
    session_regenerate_id(true);               // prevents session fixation
    $_SESSION['user_id']  = $user['user_id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role']     = $user['role'];

    // Redirect according to the role
    switch ($user['role']) {
        case 'student':
            header('Location: student.php');
            break;
        case 'prof':
            header('Location: professor.php');
            break;
        case 'admin':
            header('Location: admin.php');
            break;
        default:
            header('Location: login.php?error=invalid');
    }
    exit;
}

// 6. Incorrect credentials
header('Location: login.php?error=invalid');
exit;