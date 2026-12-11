<?php
// a. Connect to the MySQL server (no database selected yet)
$conn = new mysqli('localhost', 'root', '');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// b. Create the database if it does not exist, then select it
$sql = "CREATE DATABASE IF NOT EXISTS attendance CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
if ($conn->query($sql) === TRUE) {
    echo "Database 'attendance' created successfully (or already exists).<br>";
} else {
    die('Error creating database: ' . $conn->error);
}

if (!$conn->select_db('attendance')) {
    die('Error selecting database: ' . $conn->error);
}

// c. Create the user_account table if it does not exist
$sql = "CREATE TABLE IF NOT EXISTS user_account (
    user_id  INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email    VARCHAR(255) NOT NULL UNIQUE,
    role     ENUM('student', 'prof', 'admin') NOT NULL
)";

// d. Display the result
if ($conn->query($sql) === TRUE) {
    echo "Table 'user_account' created successfully (or already exists).<br>";
} else {
    echo 'Error creating table: ' . $conn->error;
}

$conn->close();