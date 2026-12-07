<?php
session_start();
require_once __DIR__ . '/db.php';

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

if (!$hasError) {
    $data = [
        'name'   => $name,
        'matric' => $matric,
        'phone'  => $phone,
        'room'   => $room
    ];

    if ($mode === 'session') {
        $_SESSION['saved_session'] = $data;
    } elseif ($mode === 'cookie') {
        setcookie("cookie_data", json_encode($data), time() + (86400 * 7), "/");
    } elseif ($mode === 'mysql') {
        $stmt = $conn->prepare("INSERT INTO applications (full_name, matric_no, phone_no, room_type) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $matric, $phone, $room);
        if (!$stmt->execute()) {
            $_SESSION['db_error'] = "Database Error: " . $stmt->error;
        }
        $stmt->close();
    }
}

$conn->close();
header("Location: index.php?mode=" . urlencode($mode));
exit();
?>
