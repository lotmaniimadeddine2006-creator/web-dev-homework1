<?php
// Backend for Exercise 7: saves one student's attendance state (AJAX, JSON response)
session_start();
header('Content-Type: application/json');

// Only authenticated professors may save attendance
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'prof') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'POST required']);
    exit;
}

$session_id   = isset($_POST['session_id']) ? (int) $_POST['session_id'] : 0;
$student_id   = isset($_POST['student_id']) ? (int) $_POST['student_id'] : 0;
$present      = (isset($_POST['present']) && $_POST['present'] == '1') ? 1 : 0;
$participated = (isset($_POST['participated']) && $_POST['participated'] == '1') ? 1 : 0;

if ($session_id <= 0 || $student_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

// Server-side rule: no participation without presence
if ($present === 0) {
    $participated = 0;
}

$conn = new mysqli('localhost', 'root', '', 'attendance');
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// Insert the record, or update it if it already exists
$stmt = $conn->prepare(
    'INSERT INTO attendance_record (session_id, student_id, present, participated)
     VALUES (?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE present = VALUES(present), participated = VALUES(participated)'
);
$stmt->bind_param('iiii', $session_id, $student_id, $present, $participated);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Could not save']);
}

$stmt->close();
$conn->close();