<?php
session_start();

$mode   = $_POST['mode'] ?? 'session';
$name   = trim($_POST['name'] ?? '');
$matric = strtoupper(trim($_POST['matric'] ?? ''));
$phone  = trim($_POST['phone'] ?? '');
$room   = $_POST['room'] ?? '';

$hasError = false;

if (empty($name)) {
    $_SESSION['error_name'] = "Error: Please enter your name";
    $hasError = true;
}

if (empty($matric)) {
    $_SESSION['error_matric'] = "Error: Please enter your matric no";
    $hasError = true;
} else if (!preg_match("/^[a-zA-Z0-9]{12}$/", $matric)) {
    $_SESSION['error_matric'] = "Error: Matric No must be 12 alphanumeric characters";
    $hasError = true;
}

if (empty($phone)) {
    $_SESSION['error_phone'] = "Error: Please enter your phone number";
    $hasError = true;
}

if (empty($room)) {
    $_SESSION['error_room'] = "Error: Please select a room type.";
    $hasError = true;
}

$data = [
    'name'   => $name,
    'matric' => $matric,
    'phone'  => $phone,
    'room'   => $room
];

if ($hasError) {
    $_SESSION['old_input'] = $data;
} else {
    if ($mode === 'session') {
        $isUpdate = isset($_SESSION['saved_session']);
        $_SESSION['saved_session'] = $data;
        $_SESSION['success_msg'] = $isUpdate ? "Data updated in SESSION." : "Data inserted into SESSION.";
    } elseif ($mode === 'cookie') {
        $isUpdate = isset($_COOKIE['cookie_data']);
        setcookie("cookie_data", json_encode($data), time() + 180, "/");
        $_SESSION['success_msg'] = $isUpdate ? "Data updated in COOKIES." : "Data inserted into COOKIES.";
    } elseif ($mode === 'mysql') {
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
            phone_no VARCHAR(20) NOT NULL,
            room_type VARCHAR(50) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        $check = $conn->query("SELECT id FROM applications LIMIT 1");
        if ($check && $check->num_rows > 0) {
            $row = $check->fetch_assoc();
            $id = $row['id'];
            $stmt = $conn->prepare("UPDATE applications SET full_name = ?, matric_no = ?, phone_no = ?, room_type = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $name, $matric, $phone, $room, $id);
            if ($stmt->execute()) {
                $_SESSION['success_msg'] = "Data updated in MYSQL.";
            } else {
                $_SESSION['db_error'] = "Database Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $stmt = $conn->prepare("INSERT INTO applications (full_name, matric_no, phone_no, room_type) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $matric, $phone, $room);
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

header("Location: index.php?mode=" . urlencode($mode));
exit();
?>
