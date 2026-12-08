<?php
session_start();

// Get and clean POST form inputs
$mode   = $_POST['mode'] ?? 'session';
$name   = trim($_POST['name'] ?? '');
$matric = strtoupper(trim($_POST['matric'] ?? ''));
$ic     = trim($_POST['ic'] ?? '');
$phone  = trim($_POST['phone'] ?? '');
$email  = trim($_POST['email'] ?? '');
$room   = $_POST['room'] ?? '';

$hasError = false;

// Validate name
if (empty($name)) {
    $_SESSION['error_name'] = "Error: Please enter your name";
    $hasError = true;
}

// Validate matric number (12 alphanumeric characters)
if (empty($matric)) {
    $_SESSION['error_matric'] = "Error: Please enter your matric no";
    $hasError = true;
} else if (!preg_match("/^[a-zA-Z0-9]{12}$/", $matric)) {
    $_SESSION['error_matric'] = "Error: Matric No must be 12 alphanumeric characters";
    $hasError = true;
}

// Validate IC number (12 digits)
if (empty($ic)) {
    $_SESSION['error_ic'] = "Error: Please enter your IC number";
    $hasError = true;
} else if (!preg_match("/^[0-9]{12}$/", $ic)) {
    $_SESSION['error_ic'] = "Error: IC Number must be 12 digits without dashes";
    $hasError = true;
}

// Validate phone number
if (empty($phone)) {
    $_SESSION['error_phone'] = "Error: Please enter your phone number";
    $hasError = true;
}

// Validate email format
if (empty($email)) {
    $_SESSION['error_email'] = "Error: Please enter your email";
    $hasError = true;
} else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error_email'] = "Error: Please enter a valid email address";
    $hasError = true;
}

// Validate room selection
if (empty($room)) {
    $_SESSION['error_room'] = "Error: Please select a room type.";
    $hasError = true;
}

$data = [
    'name'   => $name,
    'matric' => $matric,
    'ic'     => $ic,
    'phone'  => $phone,
    'email'  => $email,
    'room'   => $room
];

if ($hasError) {
    // Keep user inputs if validation fails
    $_SESSION['old_input'] = $data;
} else {
    // Save or update data based on storage mode
    if ($mode === 'session') {
        $isUpdate = isset($_SESSION['saved_session']);
        $_SESSION['saved_session'] = $data;
        $_SESSION['success_msg'] = $isUpdate ? "Data updated in SESSION." : "Data inserted into SESSION.";
    } elseif ($mode === 'cookie') {
        $isUpdate = isset($_COOKIE['cookie_data']);
        // Set cookie expiration to 3 minutes (180 seconds)
        setcookie("cookie_data", json_encode($data), time() + 180, "/");
        $_SESSION['success_msg'] = $isUpdate ? "Data updated in COOKIES." : "Data inserted into COOKIES.";
    } elseif ($mode === 'mysql') {
        // Connect to MySQL and create database if not exists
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

        // Update existing record if found, otherwise insert new record
        $check = $conn->query("SELECT id FROM applications LIMIT 1");
        if ($check && $check->num_rows > 0) {
            $row = $check->fetch_assoc();
            $id = $row['id'];
            $stmt = $conn->prepare("UPDATE applications SET full_name = ?, matric_no = ?, ic_no = ?, phone_no = ?, email = ?, room_type = ? WHERE id = ?");
            $stmt->bind_param("ssssssi", $name, $matric, $ic, $phone, $email, $room, $id);
            if ($stmt->execute()) {
                $_SESSION['success_msg'] = "Data updated in MYSQL.";
            } else {
                $_SESSION['db_error'] = "Database Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $stmt = $conn->prepare("INSERT INTO applications (full_name, matric_no, ic_no, phone_no, email, room_type) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $name, $matric, $ic, $phone, $email, $room);
            if ($stmt->execute()) {
                $_SESSION['success_msg'] = "Data inserted into MYSQL.";
            } else {
                $_SESSION['db_error'] = "Database Error: " . $stmt->error;
            }
            $stmt->close();
        }
        $conn->close();
    }
}

// Redirect back to index.php with active mode
header("Location: index.php?mode=" . urlencode($mode));
exit();
?>
