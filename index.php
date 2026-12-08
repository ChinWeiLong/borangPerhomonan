<?php
session_start();

// Get active storage mode from URL
$mode = $_GET['mode'] ?? 'session';
if (!in_array($mode, ['session', 'cookie', 'mysql'])) {
    $mode = 'session';
}

$savedData = null;

// Retrieve saved data based on active mode
if ($mode === 'session') {
    if (isset($_SESSION['saved_session'])) {
        $savedData = $_SESSION['saved_session'];
    }
} elseif ($mode === 'cookie') {
    if (isset($_COOKIE['cookie_data'])) {
        $decoded = json_decode($_COOKIE['cookie_data'], true);
        if (is_array($decoded)) {
            $savedData = $decoded;
        }
    }
} elseif ($mode === 'mysql') {
    // Connect to MySQL and initialize database
    $conn = new mysqli("localhost", "root", "");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $conn->query("CREATE DATABASE IF NOT EXISTS kamsis_db");
    $conn->select_db("kamsis_db");
    $conn->query("CREATE TABLE IF NOT EXISTS applications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(100) NOT NULL,
        matric_no VARCHAR(12) NOT NULL,
        ic_no VARCHAR(12) NOT NULL,
        phone_no VARCHAR(20) NOT NULL,
        email VARCHAR(100) NOT NULL,
        room_type VARCHAR(50) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Fetch the single existing record
    $result = $conn->query("SELECT * FROM applications LIMIT 1");
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $savedData = [
            'name'   => $row['full_name'],
            'matric' => $row['matric_no'],
            'ic'     => $row['ic_no'],
            'phone'  => $row['phone_no'],
            'email'  => $row['email'],
            'room'   => $row['room_type']
        ];
    }
    $conn->close();
}

// Pre-fill form with saved data or empty defaults
$formData = $savedData ?? [
    'name'   => '',
    'matric' => '',
    'ic'     => '',
    'phone'  => '',
    'email'  => '',
    'room'   => ''
];

// Keep user input if validation failed
if (isset($_SESSION['old_input'])) {
    $formData = $_SESSION['old_input'];
    unset($_SESSION['old_input']);
}

// Load HTML view
require 'borang.view.php';