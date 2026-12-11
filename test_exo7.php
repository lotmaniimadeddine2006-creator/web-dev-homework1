<?php
// Test page for Exercise 7 (professor only)
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'prof') {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Test - Exercise 7</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
    <h2>Attendance - session 1</h2>

    <table id="attendance-table" data-session-id="1" border="1" cellpadding="6">
        <tr>
            <th>Last name</th><th>First name</th><th>Present</th><th>Participated</th>
        </tr>
        <tr data-student-id="1">
            <td>lotmani</td><td>imad eddine</td>
            <td><input type="checkbox" class="present"></td>
            <td><input type="checkbox" class="participated"></td>
        </tr>
        <tr data-student-id="2">
            <td>Khelifi</td><td>Sara</td>
            <td><input type="checkbox" class="present"></td>
            <td><input type="checkbox" class="participated"></td>
        </tr>
        <tr data-student-id="3">
            <td>Mansouri</td><td>Yacine</td>
            <td><input type="checkbox" class="present"></td>
            <td><input type="checkbox" class="participated"></td>
        </tr>
    </table>

    <p id="save-status"></p>

    <script src="autosave_attendance.js"></script>
</body>
</html>